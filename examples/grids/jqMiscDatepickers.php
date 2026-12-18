<?php

class jqMiscDatepickers extends jqGrid
{
    protected function init()
    {
        $this->table = 'tbl_customer';

        #Set columns
        $this->cols = array(
            'id' => array('label' => 'ID',
                'width' => 10,
                'align' => 'center',
            ),

            'c_name' => array('label' => 'Customer name',
                'db' => "CONCAT(first_name, ' ', last_name)",
                'width' => 35,
            ),

            'date_birth' => array('label' => 'Birth date',
                'width' => 20,
                'searchoptions' => array('dataInit' => $this->initDatepicker(array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                    'minDate' => '1950-01-01',
                    'maxDate' => '2000-01-01',
                    'onSelect' => new jqGrid_Data_Raw('function(){$grid[0].triggerToolbar();}'),
                ))),
                'search_op' => 'equal',
            ),

            'date_register' => array('label' => 'Register date',
                'width' => 20,
                'searchoptions' => array('dataInit' => $this->initDateRangePicker(array(
                    'minDate' => '2011-01-01',
                    //No maxDate: the old '2011-06-10' cap locked the year/month
                    //navigation arrows inside a half-year window, so users could
                    //not reach any other month or year at all
                    'format' => 'YYYY-MM-DD',
                    //explicit month/year dropdowns in the calendar header -
                    //the small "<" ">" arrows alone are easy to miss
                    'showDropdowns' => true,
                    'ranges' => array(
                        'January 2011' => array('2011-01-01', '2011-02-01'),
                        'February 2011' => array('2011-02-01', '2011-03-01'),
                    ),
                ))),
                'search_op' => 'date_range',
            ),
        );

        $this->render_filter_toolbar = true;
    }

    protected function searchOpDateRange($c, $val)
    {
        //--------------
        // Date range
        //--------------

        if(strpos($val, ' - ') !== false)
        {
            list($start, $end) = explode(' - ', $val, 2);

            $start = strtotime(trim($start));
            $end = strtotime(trim($end));

            if(!$start or !$end)
            {
                throw new jqGrid_Exception('Invalid date format');
            }

            #Stap dates if start is bigger than end
            if($start > $end)
            {
                list($start, $end) = array($end, $start);
            }

            $start = date('Y-m-d', $start);
            $end = date('Y-m-d', $end);

            return $c['db'] . " BETWEEN '$start' AND '$end'";
        }

        //------------
        // Single date
        //------------

        $val = strtotime(trim($val));

        if(!$val)
        {
            throw new jqGrid_Exception('Invalid date format');
        }

        $val = date('Y-m-d', $val);

        return "DATE({$c['db']}) = '$val'";
    }

    protected function initDatepicker($options = null)
    {
        $options = is_array($options) ? $options : array();

        return new jqGrid_Data_Raw('function(el){$(el).datepicker(' . jqGrid_Utils::jsonEncode($options) . ');}');
    }

    protected function initDateRangePicker($options = null)
    {
        $options = is_array($options) ? $options : array();

        //daterangepicker 3.x (Dan Grossman): options + callback(start, end, label).
        //The callback stores the selected range into the search input in the
        //'YYYY-MM-DD - YYYY-MM-DD' format expected by searchOpDateRange()
        $callback = "function(start, end) {"
            . "\$(el).val(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));"
            . "if(typeof dateRangePicker_onChange == 'function') { dateRangePicker_onChange(); }"
            . "}";

        return new jqGrid_Data_Raw('function(el){$(el).daterangepicker(' . jqGrid_Utils::jsonEncode($options) . ', ' . $callback . ');}');
    }
}