<!DOCTYPE html>
<html>
<head>
    <title>Examples</title>

    <!--jQuery-->
    <script src="assets/js/jquery.min.js"></script>

    <!--jQuery UI-->
    <script src="assets/js/jquery-ui.min.js"></script>
    <link href="assets/jquery-ui/jquery-ui.min.css" rel="stylesheet" type="text/css"/>

    <script src="assets/jqgrid/plugins/ui.multiselect.js"></script>
    <link href="assets/jqgrid/plugins/ui.multiselect.min.css" rel="stylesheet" type="text/css"/>

    <!--jqGrid (free-jqGrid 4.15.5, vendored locally)-->
    <link href="assets/jqgrid/css/ui.jqgrid.min.css" rel="stylesheet" type="text/css"/>
    <script src="assets/jqgrid/js/grid.locale-en.js"></script>
    <script src="assets/jqgrid/js/jquery.jqgrid.min.js"></script>

    <!--jqGrid Extension-->
    <link href="assets/client/jqgrid-ext.css" rel="stylesheet" type="text/css"/>
    <script src="assets/client/jqgrid-ext.js"></script>

    <!-- Other plugins -->
    <script src="assets/js/jquery.form.min.js"></script>

    <!-- Code highlighter -->
    <script src="assets/js/highlight.min.js"></script>
    <link href="assets/css/highlight-vs.min.css" rel="stylesheet" type="text/css"/>

    <link rel="icon" href="misc/favicon.png" type="image/png">

    <script>
        $.extend($.jgrid.defaults,
        {
            hoverrows:false,

            viewrecords:true,
            scrollOffset:21,

            width:800,
            height:290
        });

        //$.jgrid.defaults.height = '400px';
        $.jgrid.nav.refreshtext = 'Refresh';

        $.jgrid.edit.closeAfterSubmit = true;

        $(function () {
            $('#tabs-info').html($('#descr_rus').html());

            $('#accordion').accordion({
                'animated':false
            });

            $('#tabs').tabs();

            hljs.initHighlightingOnLoad();
        });
    </script>

    <style>
        <?php if(!isset($_REQUEST['iframe'])) : ?> body {background: #F5F5F5; font-size: 11px; padding: 10px;}<?php endif;?>
        #descr {
            display: none;
        }

        #descr_rus {
            display: none;
        }

        #accordion UL {
            padding: 0;
            margin: 0;
            list-style-type: circle;
        }

        #accordion UL A {
            text-decoration: none;
            font-size: 11px;
        }

        #accordion UL A:hover {
            text-decoration: underline;
        }

        #accordion UL LI.active {
            list-style-type: disc;
        }

        .ui-widget {
            font-family: verdana;
            font-size: 12px;
        }

        .ui-jqgrid {
            font-family: tahoma, arial;
        }

        .ui-jqgrid TR.jqgrow TD {
            font-size: 11px;
        }

        .ui-jqgrid TR.jqgrow TD {
            padding-left: 5px;
            padding-right: 5px;
        }

        .ui-jqgrid TR.jqgrow A {
            color: blue;
        }

        .ui-jqgrid INPUT,
        .ui-jqgrid SELECT,
        .ui-jqgrid TEXTAREA,
        .ui-jqgrid BUTTON {
            font-family: tahoma, arial;
        }
    </style>
</head>

<body>
<?php if(isset($_REQUEST['iframe'])) : ?>
    <?php require 'templates' . DIRECTORY_SEPARATOR . $grid . '.php'; ?>
    <?php else : ?>
<table>
    <tr>
        <td width="260px" valign="top"><?php require 'templates' . DIRECTORY_SEPARATOR . '_accordion.php'; ?></td>
        <td valign="top" style="padding-left: 10px;">
            <?php require 'templates' . DIRECTORY_SEPARATOR . $grid . '.php'; ?>
            <?php require 'templates' . DIRECTORY_SEPARATOR . '_sources.php'; ?>
        </td>
    </tr>
</table>
    <?php endif; ?>
</body>
</html>
