<script>
    //--------------------------
    // Inline (whole-row) editing
    //--------------------------
    //
    // free-jqGrid has no built-in inline edit mode (unlike the commercial
    // version's navFormat), so the buttons are implemented here:
    //
    // - a 'ctrl' service column (manual, no DB representation) receives
    //   an Edit link in every row (gridComplete)
    // - Edit replaces the editable cells with text inputs (one row at
    //   a time) and swaps the link for Save | Cancel
    // - Save collects the inputs and sends ONE edit request
    //   (oper=edit, _id=rowid, col=value...) to the grid url
    // - Enter also saves, Esc restores the original values

    var inlineEditState = null; // {id: rowid, orig: {colIndex: value}}

    var opts = {
        gridComplete: inlineGridComplete
    };

    function inlineCtrlIndex($grid)
    {
        var idx = -1;

        $.each($grid.jqGrid('getGridParam', 'colModel'), function(i, cm)
        {
            if(cm.name == 'ctrl') idx = i;
        });

        return idx;
    }

    function inlineGridComplete()
    {
        var $grid = $(this);
        var ci = inlineCtrlIndex($grid);

        if(ci < 0) return;

        var rows = this.rows;

        for(var i = 1; i < rows.length; i++) //rows[0] is the header row
        {
            //don't touch a row that is being edited right now
            if(inlineEditState !== null && inlineEditState.id == rows[i].id) continue;

            $(rows[i].cells[ci]).html('<a href="#" class="inline-edit">Edit</a>');
        }

        $grid.find('a.inline-edit')
            .unbind('click')
            .bind('click', function(e)
            {
                e.preventDefault();
                inlineStartEdit($grid, $(this).closest('tr'));
            });
    }

    function inlineStartEdit($grid, $tr)
    {
        //only one row can be edited at a time
        if(inlineEditState !== null) inlineCancelEdit($grid);

        var p = $grid.jqGrid('getGridParam');
        var ci = inlineCtrlIndex($grid);

        inlineEditState = {id: $tr[0].id, orig: {}};

        $.each(p.colModel, function(i, cm)
        {
            if(i == ci || cm.editable !== true) return;

            var $td = $($tr[0].cells[i]);
            var val = $td.text();

            inlineEditState.orig[i] = val;

            $td.html('<input type="text" class="inline-input" style="width:95%;">');
            $td.find('input').val(val);
        });

        $($tr[0].cells[ci]).html(
            '<a href="#" class="inline-save">Save</a> | <a href="#" class="inline-cancel">Cancel</a>'
        );

        $grid.find('a.inline-save')
            .unbind('click')
            .bind('click', function(e)
            {
                e.preventDefault();
                inlineSaveEdit($grid, $tr);
            });

        $grid.find('a.inline-cancel')
            .unbind('click')
            .bind('click', function(e)
            {
                e.preventDefault();
                inlineCancelEdit($grid);
            });

        //Enter = save, Esc = cancel
        $tr.find('input.inline-input').on('keydown', function(e)
        {
            if(e.keyCode == 13)
            {
                e.preventDefault();
                inlineSaveEdit($grid, $tr);
            }

            if(e.keyCode == 27)
            {
                e.preventDefault();
                inlineCancelEdit($grid);
            }
        });

        $tr.find('input.inline-input').trigger('focus');
    }

    function inlineSaveEdit($grid, $tr)
    {
        var p = $grid.jqGrid('getGridParam');
        var ci = inlineCtrlIndex($grid);

        var data = {oper: 'edit', _id: inlineEditState.id};

        $.each(p.colModel, function(i, cm)
        {
            if(i == ci || cm.editable !== true) return;

            var inp = $tr[0].cells[i].getElementsByTagName('input')[0];

            if(inp) data[cm.name] = inp.value;
        });

        $.ajax({
            url: p.url,
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(resp)
            {
                if(resp && resp.error)
                {
                    alert('Server error: ' + resp.error_msg);
                    return; //keep the row in edit mode
                }

                inlineEditState = null;

                //server data is the source of truth now
                $grid.trigger('reloadGrid');
            },
            error: function(xhr)
            {
                alert('Request failed: HTTP ' + xhr.status);
            }
        });
    }

    function inlineCancelEdit($grid)
    {
        if(inlineEditState === null) return;

        var $tr = $('#jqInlineEdit tr#' + $.jgrid.jqID(inlineEditState.id));

        $.each(inlineEditState.orig, function(i, val)
        {
            $($tr[0].cells[i]).text(val);
        });

        inlineEditState = null;

        inlineGridComplete.call($('#jqInlineEdit')[0]);
    }

    <?= $rendered_grid ?>
</script>

<div id="descr">
    Inline (whole-row) editing.<br><br>
    This example shows how to implement inline editing with a service column:<br><br>
    - the 'ctrl' column is declared with <b>manual => true</b>, so the PHP class
    skips it in all SQL statements (SELECT/INSERT/UPDATE)<br>
    - in <b>gridComplete</b> every row receives an <b>Edit</b> link<br>
    - clicking <b>Edit</b> turns the row cells into inputs (only one row
    can be edited at a time) and shows <b>Save</b> and <b>Cancel</b> links<br>
    - <b>Save</b> (or <b>Enter</b>) collects the inputs and sends a single
    edit request (oper=edit) to the server, then reloads the grid<br>
    - <b>Cancel</b> (or <b>Esc</b>) restores the original values
</div>

<div id="descr_rus">
    Инлайн-редактирование строки целиком.<br><br>
    Пример показывает, как сделать инлайн-редактирование через служебную колонку:<br><br>
    - колонка 'ctrl' объявлена с <b>manual => true</b>, поэтому PHP-класс
    пропускает её во всех SQL-запросах (SELECT/INSERT/UPDATE)<br>
    - в <b>gridComplete</b> каждая строка получает ссылку <b>Edit</b><br>
    - клик по <b>Edit</b> превращает ячейки строки в поля ввода (одновременно
    редактируется только одна строка) и показывает ссылки <b>Save</b> и <b>Cancel</b><br>
    - <b>Save</b> (или <b>Enter</b>) собирает значения полей и отправляет на
    сервер один запрос изменения (oper=edit), затем таблица перезагружается<br>
    - <b>Cancel</b> (или <b>Esc</b>) восстанавливает исходные значения
</div>
