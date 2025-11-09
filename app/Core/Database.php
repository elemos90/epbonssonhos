<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Classe de conexão com banco de dados (Singleton)
 */
class Database
{
    private static $instance = null;
    private $connection;
    
    private function __construct($config)
    {
        try {
            $dsn = sprintf(
                "%s:host=%s;port=%d;dbname=%s;charset=%s",
                $config['driver'],
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset']
            );
            
            $this->connection = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $config['options']
            );
            
        } catch (PDOException $e) {
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }
    }
    
    /**
     * Obter instância única do banco de dados
     */
    public static function getInstance($config = null)
    {
        if (self::$instance === null) {
            if ($config === null) {
                throw new \Exception("Database configuration is required for first initialization");
            }
            self::$instance = new self($config);
        }
        
        return self::$instance;
    }
    
    /**
     * Obter conexão PDO
     */
    public function getConnection()
    {
        return $this->connection;
    }
    
    /**
     * Executar query
     */
    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new \Exception("Query failed: " . $e->getMessage());
        }
    }
    
    /**
     * Iniciar transação
     */
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }
    
    /**
     * Confirmar transação
     */
    public function commit()
    {
        return $this->connection->commit();
    }
    
    /**
     * Reverter transação
     */
    public function rollback()
    {
        return $this->connection->rollBack();
    }
    
    /**
     * Obter último ID inserido
     */
    public function lastInsertId()
    {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Prevenir clonagem
     */
    private function __clone() {}
    
    /**
     * Prevenir deserialização
     */
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}
