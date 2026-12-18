<?php

abstract class jqGrid_DB
{
    /** @var $Loader jqGridLoader */
    protected $Loader;
    protected $db_type;

    /**
     * Establish connection to database
     *
     * @abstract
     * @return void
     */
    abstract public function link();

    /**
     * Execute SQL-query
     *
     * @abstract
     * @param $query
     * @return resource
     */
    abstract public function query($query);

    /**
     * Fetch-assoc one row
     *
     * @abstract
     * @param resource $result
     * @return array
     */
    abstract public function fetch($result);

    /**
     * Like PDO::quote
     * @abstract
     * @param mixed $value
     * @return string
     */
    abstract public function quote($value);

    /**
     * Like PDO::rowCount and *_affected_rows
     * @abstract
     * @param resource $result
     * @return integer
     */
    abstract public function rowCount($result);

    /**
     * @param jqGridLoader $loader
     */
    public function __construct(jqGridLoader $loader)
    {
        $this->Loader = $loader;
    }

    /**
     * INSERT query wrapper
     *
     * @param string $tblName - table name
     * @param array $ins - key => value pairs
     * @param bool $last_insert_id - if true - returns last insert id
     * @param string|null $pkColumn - primary key column (for PostgreSQL RETURNING)
     * @return mixed
     */
    public function insert($tblName, array $ins, $last_insert_id = false, $pkColumn = null)
    {
        $tblName = jqGrid_Utils::checkAlphanum($tblName);
        $ins = $this->cleanArray($ins);

        if(empty($ins))
        {
            throw new jqGrid_Exception('No data to insert');
        }

        $q = "INSERT INTO $tblName (" . implode(', ', array_keys($ins)) . ") VALUES (" . implode(', ', $ins) . ")";

        #Special handling for PostgreSQL
        if($last_insert_id and $this->db_type == 'postgresql')
        {
            $returning = '*';

            #Return only the real PK column instead of relying on column order
            if($pkColumn !== null and $pkColumn !== '')
            {
                $pkColumn = jqGrid_Utils::checkAlphanum($pkColumn);

                if($pkColumn !== '') $returning = $pkColumn;
            }

            $q .= ' RETURNING ' . $returning;
        }

        $result = $this->query($q);

        if($last_insert_id)
        {
            switch($this->db_type)
            {
                case 'postgresql':
                    $row = $this->fetch($result);
                    if(!is_array($row)) return null;

                    if($pkColumn !== null and $pkColumn !== '' and array_key_exists($pkColumn, $row))
                    {
                        return $row[$pkColumn];
                    }

                    return array_shift($row);
                    break;

                case 'mssql':
                    $row = $this->fetch($this->query("SELECT @@IDENTITY AS mixLastId"));
                    return is_array($row) ? array_shift($row) : null;
                    break;

                default:
                    return $this->lastInsertId();
                    break;
            }
        }

        return $result;
    }

    /**
     * UPDATE query wrapper
     * Be careful with string $cond - it is not clean!
     *
     * @param string $tblName - table name
     * @param array $upd - key => value pairs
     * @param mixed $cond - key => value pairs, integer (for id=) or string
     * @param bool $row_count - if true - return row count (affected_rows)
     * @return mixed
     */
    public function update($tblName, array $upd, $cond, $row_count = false)
    {
        $tblName = jqGrid_Utils::checkAlphanum($tblName);
        $upd = $this->cleanArray($upd);

        $set = array();
        $where = array();

        #Build 'set'
        foreach($upd as $k => $v)
        {
            $set[] = $k . '=' . $v;
        }

        #Build 'where'
        if(is_numeric($cond)) //simple id=
        {
            $where[] = 'id=' . intval($cond);
        }
        elseif(is_array($cond))
        {
            $cond = $this->cleanArray($cond);

            foreach($cond as $k => $v)
            {
                if($v === 'NULL')
                {
                    $where[] = $k . ' IS NULL';
                }
                else
                {
                    $where[] = $k . '=' . $v;
                }
            }
        }

        #Execute
        $q = "UPDATE $tblName SET " . implode(', ', $set) . " WHERE " . ($where ? implode(' AND ', $where) : $cond);

        $result = $this->query($q);

        if($row_count)
        {
            return $this->rowCount($result);
        }

        return $result;
    }

    /**
     * DELETE query wrapper
     *
     * @param string $tblName - table name
     * @param mixed $cond - key => value pairs, integer (for id=) or string
     * @return resource
     */
    public function delete($tblName, $cond)
    {
        $tblName = jqGrid_Utils::checkAlphanum($tblName);
        $where = array();

        #Build 'where'
        if(is_numeric($cond))
        {
            $where[] = 'id=' . intval($cond);
        }
        elseif(is_array($cond))
        {
            $cond = $this->cleanArray($cond);

            foreach($cond as $k => $v)
            {
                if($v === 'NULL')
                {
                    $where[] = $k . ' IS NULL';
                }
                else
                {
                    $where[] = $k . '=' . $v;
                }
            }
        }

        $q = "DELETE FROM $tblName WHERE " . ($where ? implode(' AND ', $where) : $cond);

        $result = $this->query($q);

        return $result;
    }

    /**
     * Get database-spcific lastInsertId
     * Overload it!
     *
     * @return integer
     */
    public function lastInsertId()
    {
        return null;
    }

    /**
     * Get database type
     * @return string
     */
    public function getType()
    {
        return $this->db_type;
    }

    /**
     * Shortcut for creating new 'jqGrid_Data_Raw' object
     *
     * @param string $val
     * @return jqGrid_Data_Raw
     */
    public function raw($val)
    {
        return new jqGrid_Data_Raw($val);
    }

    /**
     * Clean array keys and values for later use in SQL
     *
     * @param array $arr
     * @return array
     */
    protected function cleanArray(array $arr)
    {
        $clean = array();

        foreach($arr as $k => $v)
        {
            $key = jqGrid_Utils::checkAlphanum($k);

            if(is_object($v) and $v instanceof jqGrid_Data)
            {
                $val = strval($v); //no escaping on specififc field
            }
            elseif(is_null($v) or is_scalar($v))
            {
                $val = is_null($v) ? 'NULL' : $this->quote($v);
            }
            else
            {
                $shown = is_object($v) ? get_class($v) : gettype($v);
                throw new jqGrid_Exception("Invalid value for field '$key' ($shown)");
            }

            $clean[$key] = $val;
        }

        return $clean;
    }
}