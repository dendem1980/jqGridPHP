<?php
/**
 * The recommended PDO driver for jqGridPHP
 */

class jqGrid_DB_Pdo extends jqGrid_DB
{
    protected $connection = null;

    public function __construct(jqGridLoader $loader)
    {
        parent::__construct($loader);

        $dsn = (string)$loader->get('pdo_dsn');
        $pos = strpos($dsn, ':');
        $prefix = ($pos === false) ? '' : substr($dsn, 0, $pos);

        #Normalize DSN prefix to the internal db_type names used across the library
        switch($prefix)
        {
            case 'pgsql':
                $this->db_type = 'postgresql';
                break;

            case 'sqlsrv':
            case 'dblib':
            case 'mssql':
                $this->db_type = 'mssql';
                break;

            default:
                $this->db_type = $prefix;
                break;
        }
    }

    public function link()
    {
        if($this->connection) return $this->connection;

        $dsn = $this->Loader->get('pdo_dsn');
        $user = $this->Loader->get('pdo_user');
        $pass = $this->Loader->get('pdo_pass');
        $opts = $this->Loader->get('pdo_options');

        try
        {
            $this->connection = new PDO($dsn, $user, $pass, $opts);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e)
        {
            throw new jqGrid_Exception_DB($e->getMessage(), null, $e->getCode());
        }

        return $this->connection;
    }

    public function query($sql)
    {
        try
        {
            return $this->link()->query($sql);
        }
        catch(PDOException $e)
        {
            throw new jqGrid_Exception_DB($e->getMessage(), array('query' => $sql), $e->getCode());
        }
    }

    public function fetch($result)
    {
        return $result->fetch(PDO::FETCH_ASSOC);
    }

    public function quote($val)
    {
        if(is_null($val))
        {
            return $val;
        }

        return $this->link()->quote($val);
    }

    public function rowCount($result)
    {
        return $result->rowCount();
    }

    public function lastInsertId($name = null)
    {
        return $this->link()->lastInsertId($name);
    }
}