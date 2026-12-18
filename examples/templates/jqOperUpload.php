<script>
    var opts =
    {
        'caption':'File Uploading',
        'editurl':null, //this is required for dataProxy effect
        'dataProxy':$.jgrid.ext.ajaxFormProxy //our charming dataProxy ^__^
    }

    <?= $rendered_grid ?>
    $grid.filterToolbar();

</script>

<div id="descr">
    Please upload any image below 10MB.<br>
    Form data and file upload submit in a single request<br>
    via XMLHttpRequest + FormData (no extra plugins needed).
</div>

<div id="descr_rus">
    Загрузите изображение размером до 10MB.<br>
    Все данные отправляются на сервер в одном запросе<br>
    через XMLHttpRequest + FormData (без сторонних плагинов).
</div>

<style>
    .ui-jqgrid TR.jqgrow IMG {
        margin: 2px;
    }
</style>