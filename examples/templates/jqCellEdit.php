<script>
    var opts = {
        //jqGrid's default cell-edit handler accepts any server response;
        //this one shows a server-side error and keeps the cell in edit mode
        afterSubmitCell: function(xhr, rowid, colname, value)
        {
            var resp = {};

            try { resp = JSON.parse(xhr.responseText); } catch(e) {}

            if(resp.error)
            {
                alert('Server error: ' + resp.error_msg);
                return false; //do not accept the cell as saved
            }

            return true;
        }
    };

    <?= $rendered_grid ?>
</script>

<div id="descr">
    Edit on cell click.<br><br>
    This example uses jqGrid's native cell editing mode (<b>cellEdit: true</b>).<br><br>
    Click any editable cell to turn it into an input. Then:<br>
    - <b>Enter</b> - save the cell (a single-field edit request is sent to the server)<br>
    - <b>Esc</b> - cancel the editing<br>
    - <b>Tab</b> - move to the next editable cell (the current one is saved)<br><br>
    The 'cellurl' option is rendered by the PHP class automatically and
    points to the same script, so no extra server code is needed.
</div>

<div id="descr_rus">
    Редактирование по нажатию на ячейку.<br><br>
    Пример использует нативный режим редактирования ячеек jqGrid (<b>cellEdit: true</b>).<br><br>
    Кликните по любой редактируемой ячейке - она превратится в поле ввода. Далее:<br>
    - <b>Enter</b> - сохранить ячейку (на сервер уходит запрос на изменение одного поля)<br>
    - <b>Esc</b> - отменить редактирование<br>
    - <b>Tab</b> - перейти к следующей редактируемой ячейке (текущая сохраняется)<br><br>
    Опция 'cellurl' генерируется PHP-классом автоматически и указывает на тот же
    скрипт, поэтому дополнительный серверный код не нужен.
</div>
