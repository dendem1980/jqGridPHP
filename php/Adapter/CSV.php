<?php

abstract class jqGrid_Adapter_CSV extends jqGrid
{
    protected $csv;

    protected function beforeInit()
    {
        $this->do_search = false;
        $this->do_agg = false;
    }

    protected function afterInit()
    {
        if(!$this->csv)
        {
            throw new jqGrid_Exception("Variable 'csv' must be defined!");
        }
    }

    /**
     * CSV column keys in file order (manual and unset columns are not stored)
     *
     * @return array
     */
    protected function csvKeys()
    {
        $keys = array();

        foreach($this->cols as $k => $c)
        {
            if(!empty($c['manual']) or !empty($c['unset'])) continue;

            $keys[] = $k;
        }

        return $keys;
    }

    protected function getDataRows()
    {
        foreach($this->readCSV() as $r)
        {
            $this->addRow($r);
        }
    }

    protected function opAdd($ins)
    {
        $rows = $this->readCSV();
        $row_keys = array_keys($rows);
        $last_id = empty($row_keys) ? 0 : intval(end($row_keys));

        $new_id = $last_id + 1;

        $new_row = array();

        #Preserve column order!
        foreach($this->csvKeys() as $k)
        {
            if($k == $this->primary_key[0])
            {
                $new_row[$k] = $new_id;
            }
            else
            {
                $new_row[$k] = isset($ins[$k]) ? $ins[$k] : null;
            }
        }

        $rows[$new_id] = $new_row;

        $this->writeCSV($rows);

        return $new_id;
    }

    protected function opEdit($id, $upd)
    {
        $id = strval($id);
        $rows = $this->readCSV();

        if(!isset($rows[$id]))
        {
            throw new jqGrid_Exception('Record not found');
        }

        $writable = array_flip($this->csvKeys());

        unset($writable[$this->primary_key[0]]);

        foreach($upd as $k => $v)
        {
            if(isset($writable[$k]))
            {
                $rows[$id][$k] = $v;
            }
        }

        $this->writeCSV($rows);
    }

    protected function opDel($ids)
    {
        $rows = $this->readCSV();

        foreach(explode(',', $ids) as $id) //ensure multiselect support
        {
            unset($rows[strval($id)]);
        }

        $this->writeCSV($rows);
    }

    protected function readCSV()
    {
        $file = fopen($this->csv, 'rb');

        if(!$file)
        {
            throw new jqGrid_Exception("Unable to open CSV file: {$this->csv}");
        }

        $keys = $this->csvKeys();
        $rows = array();

        while(($r = fgetcsv($file, null, ',', '"', '')) !== false)
        {
            if($r === array(null))
            {
                continue;
            }

            #Align row size with expected columns
            $r = array_pad(array_slice($r, 0, count($keys)), count($keys), null);

            $r = array_combine($keys, $r);
            $rows[strval($r[$this->primary_key[0]])] = $r;
        }

        fclose($file);

        return $rows;
    }

    protected function writeCSV(array $rows)
    {
        $file = fopen($this->csv, 'wb');

        if(!$file)
        {
            throw new jqGrid_Exception("Unable to open CSV file: {$this->csv}");
        }

        $keys = $this->csvKeys();

        foreach($rows as $r)
        {
            $line = array();

            foreach($keys as $k)
            {
                $line[] = isset($r[$k]) ? $r[$k] : null;
            }

            fputcsv($file, $line, ',', '"', '');
        }

        fclose($file);

        return true;
    }
}