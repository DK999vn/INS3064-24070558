<?php
namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Abstract base model injecting the Singleton PDO connection.
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
}
