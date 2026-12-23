layui.use(['element'], function () {
    var $ = layui.$;

    var $input = $('#home-search');
    var $items = $('#home-feedback-list .home-feedback');
    var $empty = $('#home-empty');

    $input.on('input', function () {
        var keyword = $.trim(String($(this).val() || '')).toLowerCase();
        var visible = 0;

        $items.each(function () {
            var matched = !keyword
                || String($(this).data('keyword') || '').indexOf(keyword) !== -1;

            $(this).toggle(matched);

            if (matched) {
                visible++;
            }
        });

        $empty.prop('hidden', visible !== 0);
    });
});
