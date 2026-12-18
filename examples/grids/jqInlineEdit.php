<?php

class jqInlineEdit extends jqGrid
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
                'width' => 8,
                'align' => 'center',
                'editable' => false, //id is non-editable
            ),

            'first_name' => array('label' => 'First name',
                'width' => 24,
            ),

            'last_name' => array('label' => 'Last name',
                'width' => 24,
            ),

            'email' => array('label' => 'Email',
                'width' => 28,
            ),

            'phone' => array('label' => 'Phone',
                'width' => 14,
                'align' => 'center',
            ),

            #Service column with Edit/Save/Cancel buttons.
            #'manual' => true means: no 'db' expression, the column is
            #skipped by the SQL builder (SELECT/INSERT/UPDATE) and never
            #leaves the client. The cell content is injected on the client
            #side (see templates/jqInlineEdit.php)
            'ctrl' => array('label' => 'Action',
                'manual' => true,
                'width' => 14,
                'align' => 'center',
                'editable' => false,
                'search' => false,
                'sortable' => false,
            ),
        );

        #Add filter toolbar
        $this->render_filter_toolbar = true;
    }
}
