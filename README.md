# engine-mongodb-lock

MongoDB-backed implementation of the Engine lock repository.

Requires PHP 8.4 or later and `ext-mongodb`.

From your application directory, add the GitHub repositories and install the package.

```sh
composer config repositories.engine-core vcs https://github.com/ubercool-tech/engine-core.git
composer config repositories.engine-lock vcs https://github.com/ubercool-tech/engine-lock.git
composer config repositories.engine-mongodb vcs https://github.com/ubercool-tech/engine-mongodb.git
composer config repositories.engine-mongodb-lock vcs https://github.com/ubercool-tech/engine-mongodb-lock.git
composer require ubercool-tech/engine-mongodb-lock:^1.0.1
```

Licensed under the [MIT License](LICENSE).
