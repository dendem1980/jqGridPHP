<!DOCTYPE html>
<html>
<head>
    <title>Examples</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--jQuery-->
    <script src="assets/js/jquery.min.js"></script>

    <script>
    // Minimal compat shim: utility functions removed from jQuery core in 4.0
    // but still used internally by free-jqGrid 4.15.5 and daterangepicker 3.1.
    // No-ops on jQuery 3.x. On the jquery4 branch this restores 3.x behavior.
    (function ($) {
        if (!$.isFunction) {
            $.isFunction = function (obj) {
                return typeof obj === "function";
            };
        }
        if (!$.isArray) {
            $.isArray = Array.isArray;
        }
        if (!$.trim) {
            $.trim = function (text) {
                return text == null ? "" : (text + "").replace(/^[\s\uFEFF\xA0]+|[\s\uFEFF\xA0]+$/g, "");
            };
        }
        if (!$.parseJSON) {
            $.parseJSON = JSON.parse;
        }
        if (!$.type) {
            $.type = function (obj) {
                if (obj == null) {
                    return obj + "";
                }
                return typeof obj === "object" || typeof obj === "function" ?
                    Object.prototype.toString.call(obj).match(/\s([a-z]+)/i)[1].toLowerCase() || "object" :
                    typeof obj;
            };
        }
    })(jQuery);
    </script>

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

    <!-- Code highlighter -->
    <script src="assets/js/highlight.min.js"></script>
    <link href="assets/css/highlight-vs.min.css" rel="stylesheet" type="text/css"/>

    <link rel="icon" href="misc/favicon.png" type="image/png">

    <script>
        // Responsive width helpers (fallback when width is not yet known,
        // e.g. very early script evaluation in some engines)
        function __jqAvailW()
        {
            var w = $(window).width() || document.documentElement.clientWidth || 0;
            return w > 0 ? w : 824;
        }

        function __jqGridW()
        {
            var w = __jqAvailW();
            return w > 824 ? 800 : Math.max(280, w - 24);
        }

        $.extend($.jgrid.defaults,
        {
            hoverrows:false,

            viewrecords:true,
            scrollOffset:21,

            width: __jqGridW(),
            height:290
        });

        // Responsive: keep grids fitted to the viewport on resize/orientation change.
        // Grids register themselves in window.__jqGrids (see jqGrid render code).
        var __jqFitT;
        function __jqFitGrids()
        {
            var w = __jqGridW();
            var grids = window.__jqGrids || [];
            for(var i = 0; i < grids.length; i++)
            {
                var $g = grids[i];
                if($g && $g.length && $g[0].p)
                {
                    $g.jqGrid('setGridWidth', w);
                }
            }
        }
        $(window).on('resize orientationchange', function ()
        {
            clearTimeout(__jqFitT);
            __jqFitT = setTimeout(__jqFitGrids, 250);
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

        /* ---------- Mobile ---------- */
        @media (max-width: 820px) {
            body {
                padding: 4px;
            }

            /* Stack the navigation accordion above the grid */
            table.layout,
            table.layout > tbody,
            table.layout > tr,
            table.layout > tbody > tr,
            table.layout > tbody > tr > td {
                display: block;
                width: auto !important;
            }

            table.layout > tbody > tr > td.layout-main {
                padding-left: 0 !important;
                padding-top: 10px;
            }

            /* Bigger, touch-friendly text */
            .ui-widget {
                font-size: 13px;
            }

            .ui-jqgrid TR.jqgrow TD {
                font-size: 12px;
            }

            /* 16px prevents iOS Safari from zooming into focused inputs */
            .ui-search-table INPUT,
            .ui-jqgrid INPUT,
            .ui-jqgrid SELECT,
            .ui-jqgrid TEXTAREA {
                font-size: 16px;
            }

            /* Code samples scroll instead of stretching the page */
            #tabs pre {
                max-width: 100%;
                overflow: auto;
            }

            #tabs pre code {
                white-space: pre;
                word-wrap: normal;
            }
        }
    </style>
</head>

<body>
<?php if(isset($_REQUEST['iframe'])) : ?>
    <?php require 'templates' . DIRECTORY_SEPARATOR . $grid . '.php'; ?>
    <?php else : ?>
<table class="layout">
    <tr>
        <td class="layout-side" width="260px" valign="top"><?php require 'templates' . DIRECTORY_SEPARATOR . '_accordion.php'; ?></td>
        <td class="layout-main" valign="top" style="padding-left: 10px;">
            <?php require 'templates' . DIRECTORY_SEPARATOR . $grid . '.php'; ?>
            <?php require 'templates' . DIRECTORY_SEPARATOR . '_sources.php'; ?>
        </td>
    </tr>
</table>
    <?php endif; ?>
</body>
</html>
