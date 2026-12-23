layui.use(['form', 'layer', 'jquery'], function () {
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;

    form.verify({
        title: function (value) {
            if (value.length > 200) {
                return '标题不能超过 200 个字符';
            }
        },
        content: function (value) {
            if (value.length > 5000) {
                return '内容不能超过 5000 个字符';
            }
        }
    });

    form.on('submit(home-feedback-submit)', function (data) {
        var $btn = $(data.elem).prop('disabled', true).addClass('layui-btn-disabled');

        $.ajax({
            url: '/feedback',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data.field),
            success: function (res) {
                if (res && res.ok) {
                    layer.msg(res.message || '提交成功', { icon: 1 });
                    document.getElementById('home-feedback-form').reset();
                    form.render();
                    return;
                }
                layer.msg((res && res.error) || '提交失败', { icon: 2 });
            },
            error: function (xhr) {
                var message = '提交失败，请稍后重试';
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
