<script>
    <?= $rendered_grid ?>
</script>

<div id="descr">
    Horizontal scrolling without squeezing the columns.<br><br>
    This example uses <b>shrinkToFit: false</b> with generous fixed column
    widths (the sum is larger than the grid width). Instead of squeezing
    every column into the viewport (see the "Basic grid" example), the grid
    gets its own horizontal scrollbar inside the body area, while the header
    row stays in sync with the body scroll.<br><br>
    The normal pager, sorting and searching still work - unlike the virtual
    scroll mode (scroll: true), only the current page is loaded.<br><br>
    Try resizing the browser window: the grid container resizes, the column
    widths stay intact.
</div>

<div id="descr_rus">
    Горизонтальная прокрутка колонок без ужимания ширины.<br><br>
    В примере используется <b>shrinkToFit: false</b> с щедрыми фиксированными
    ширинами колонок (их сумма больше ширины таблицы). Вместо того чтобы
    ужимать все колонки под ширину окна (см. пример «Базовая таблица»),
    таблица получает собственную горизонтальную прокрутку внутри области
    данных, а заголовок таблицы синхронизируется с прокруткой данных.<br><br>
    Обычный постраничный навигатор, сортировка и поиск продолжают работать -
    в отличие от режима виртуальной прокрутки (scroll: true), загружается
    только текущая страница.<br><br>
    Попробуйте изменить размер окна браузера: контейнер таблицы меняет
    ширину, а ширины колонок остаются нетронутыми.
</div>
