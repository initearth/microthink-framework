layui.use(['form', 'layer', 'jquery'], function () {
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;

    form.on('submit(admin-login)', function (data) {
        var $btn = $(data.elem).prop('disabled', true).addClass('layui-btn-disabled');

        $.ajax({
            url: '/admin/login',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data.field),
            success: function (res) {
                if (res && res.ok) {
                    layer.msg('登录成功', { icon: 1 });
                    location.href = res.redirect || '/';
                    return;
                }
                layer.msg((res && res.error) || '登录失败', { icon: 2 });
            },
            error: function (xhr) {
                var message = '登录失败，请稍后重试';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }
                layer.msg(message, { icon: 2 });
            },
            complete: function () {
                $btn.prop('disabled', false).removeClass('layui-btn-disabled');
            }
        });

        return false;
    });
});
