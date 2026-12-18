<?php

class jqCellEdit extends jqGrid
{
    protected function init()
    {
        #Set database table
        $this->table = 'tbl_customer';

        #Make all columns editable by default
        $this->cols_default = array('editable' => true);

        #Set columns
        $this->cols = array(

            'id' => array('label' => 'ID',
                'width' => 10,
                'align' => 'center',
                'editable' => false, //id is non-editable
            ),

            'first_name' => array('label' => 'First name',
                'width' => 30,
            ),

            'last_name' => array('label' => 'Last name',
                'width' => 30,
            ),

            'email' => array('label' => 'Email',
                'width' => 30,
            ),

            'phone' => array('label' => 'Phone',
                'width' => 20,
                'align' => 'center',
            ),
        );

        #Native jqGrid cell editing mode:
        #a single click on a cell turns it into an input,
        #'cellurl' is rendered automatically and points to this same script
        $this->options['cellEdit'] = true;

        #Add filter toolbar
        $this->render_filter_toolbar = true;
    }
}
