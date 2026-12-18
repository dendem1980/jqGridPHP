<?php

class jqOutHscroll extends jqGrid
{
    protected function init()
    {
        #Set database table
        $this->table = 'tbl_customer';

        #Every column gets a generous FIXED pixel width.
        #The sum (~1140px) is deliberately larger than the grid width (800px)
        $this->cols = array(

            'id' => array('label' => 'ID',
                'width' => 50,
                'align' => 'center',
            ),

            'first_name' => array('label' => 'First name',
                'width' => 140,
            ),

            'last_name' => array('label' => 'Last name',
                'width' => 140,
            ),

            'email' => array('label' => 'Email',
                'width' => 200,
            ),

            'phone' => array('label' => 'Phone',
                'width' => 130,
                'align' => 'center',
            ),

            'discount' => array('label' => 'Discount',
                'width' => 90,
                'align' => 'right',
            ),

            'contract_type' => array('label' => 'Contract type',
                'width' => 110,
                'align' => 'center',
                'formatter' => 'select',
                'formatoptions' => array('value' => new jqGrid_Data_Value(array(
                    1 => 'Short',
                    2 => 'Long',
                    3 => 'Permanent',
                ))),
            ),

            'date_birth' => array('label' => 'Birth date',
                'width' => 110,
                'align' => 'center',
            ),

            'date_register' => array('label' => 'Register date',
                'width' => 170,
                'align' => 'center',
            ),
        );

        #--------------------------
        #Horizontal scroll experiment
        #--------------------------
        #
        #shrinkToFit:false -> columns keep their declared pixel widths and
        #the inner table (.ui-jqgrid-btable) becomes wider than the grid.
        #The theme css gives .ui-jqgrid-bdiv "overflow:auto", so the grid
        #gets its OWN horizontal scrollbar; the header row (hDiv) is kept
        #in sync with the body scroll by the library itself.
        #
        #Unlike the virtual scroll mode (scroll:true) this keeps the normal
        #pager, sorting and searching - only the current page is loaded.
        #
        #Compare with the "Basic grid" example: the same window width there
        #squeezes all columns instead of scrolling.
        $this->options['shrinkToFit'] = false;
        $this->options['forceFit'] = false;
    }
}
