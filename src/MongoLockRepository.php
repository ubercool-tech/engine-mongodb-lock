<?php

namespace Engine\Lock\MongoDB;

use Engine\Database\Exception\CoreDatabaseException;
use Engine\Database\MongoDB\MongoDBClient;
use Engine\Lock\Contract\LockRepositoryInterface;
use MongoDB\BSON\UTCDateTime;

class MongoLockRepository implements LockRepositoryInterface
{
    public function __construct(
        private string $storageCollectionName,
        private MongoDBClient $storage,
    )
    {
    }

    /**
     * @throws CoreDatabaseException
     */
    public function acquire(string $key, int $ttl = 10): bool
    {
        $this
            ->storage
            ->delete(
                $this->storageCollectionName,
                [
                    'expiresAt' => [
                        '$lte' => new UTCDateTime(),
                    ],
                ],
            );

        try {
            $this
                ->storage
                ->insert(
                    $this->storageCollectionName,
                    [
                        'key' => $key,
                        'expiresAt' => new UTCDateTime(
                            (time() + $ttl) * 1000,
                        ),
                    ],
                );
        } catch (CoreDatabaseException $exception) {
            if ($this->isDuplicateKeyException($exception)) {
                return false;
            }

            throw $exception;
        }

        return true;
    }

    /**
     * @throws CoreDatabaseException
     */
    public function release(string $key): void
    {
        $this
            ->storage
            ->delete(
                $this->storageCollectionName,
                [
                    'key' => $key,
                ],
            );
    }

    private function isDuplicateKeyException(CoreDatabaseException $exception): bool
    {
        $error = (string) ($exception->getContext()['error'] ?? '');

        return str_contains($error, 'E11000')
            || str_contains($error, 'duplicate key');
    }
}
