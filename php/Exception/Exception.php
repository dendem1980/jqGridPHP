<?php

class jqGrid_Exception extends Exception
{
    protected $data;
    protected $exception_type = 'common';
    protected $output_type = 'json';

    public function __construct($message, $data = null, $code = 0)
    {
        $this->data = $data;

        #PHP 8: Exception code must be an integer
        if(!is_numeric($code))
        {
            $code = 0;
        }

        return parent::__construct($message, (int)$code);
    }

    public function getData()
    {
        return $this->data;
    }

    public function getExceptionType()
    {
        return $this->exception_type;
    }

    public function getOutputType()
    {
        return $this->output_type;
    }
}