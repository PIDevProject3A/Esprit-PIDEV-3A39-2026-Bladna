<?php

namespace App\EventListener;

use Doctrine\DBAL\Event\ConnectionEventArgs;
use Doctrine\DBAL\Platforms\SqlitePlatform;

/**
 * Enables SQLite foreign key constraints on every connection.
 * SQLite requires PRAGMA foreign_keys = ON per connection.
 */
class SQLiteForeignKeyListener
{
    public function postConnect(ConnectionEventArgs $args): void
    {
        $connection = $args->getConnection();
        
        if ($connection->getDatabasePlatform() instanceof SqlitePlatform) {
            $connection->executeStatement('PRAGMA foreign_keys = ON');
        }
    }
}
