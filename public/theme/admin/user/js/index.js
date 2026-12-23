layui.use(['table', 'form', 'layer', 'util', 'jquery'], function () {
    var table = layui.table;
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;

    var $form = $('#user-form');
    var layerIndex = null;

    table.render({
        elem: '#user-table',
        url: '/admin/store/user/items',
        page: true,
        limit: 10,
        limits: [10, 20, 50],
        cols: [[
            { field: 'id', title: 'ID', width: 70, sort: true },
            { field: 'username', title: '用户名', width: 130 },
            { field: 'title', title: '标题', width: 120 },
            { field: 'wname', title: '真实姓名', width: 120 },
            { field: 'email', title: '邮箱', minWidth: 180 },
            { field: 'cid', title: '用户组', width: 90 },
            { field: 'disabled', title: '状态', width: 90, templet: '#user-status-tpl' },
            { field: 'lasttime', title: '最后登录', width: 160, templet: '#user-time-tpl' },
            { field: 'create_time', title: '创建时间', width: 160, templet: '#user-time-tpl' },
            { title: '操作', width: 140, fixed: 'right', toolbar: '#user-ops-tpl' }
        ]],
        parseData: function (res) {
            return {
                code: res.code,
                msg: res.msg,
                count: res.count,
                data: res.data
            };
        }
    });

    function reload(keyword) {
        table.reload('user-table', {
            where: { keyword: keyword || '' },
            page: { curr: 1 }
        });
    }

    function closeForm() {
        if (layerIndex !== null) {
            layer.close(layerIndex);
            layerIndex = null;
        }
    }

    function openForm(data) {
        var isEdit = data && data.id > 0;

        $form[0].reset();
        $form.find('input[name="id"]').val(isEdit ? data.id : 0);

        if (isEdit) {
            $.each(['username', 'email', 'title', 'name', 'wname', 'tel', 'mobile', 'cid'], function (_, key) {
                $form.find('[name="' + key + '"]').val(data[key] == null ? '' : data[key]);
            });
            $form.find('input[name="disabled"][value="' + (Number(data.disabled) === 1 ? 1 : 0) + '"]').prop('checked', true);
        }

        form.render(null, 'user-form');

        layerIndex = layer.open({
            type: 1,
            title: isEdit ? '编辑用户 #' + data.id : '新增用户',
            area: ['560px', 'auto'],
            content: $form,
            cancel: function () {
                layerIndex = null;
            }
        });
    }

    $('#user-add').on('click', function () {
        openForm(null);
    });

    $('#user-search').on('click', function () {
        reload($.trim(String($('#user-keyword').val() || '')));
    });

    $('#user-keyword').on('keydown', function (event) {
        if (event.key === 'Enter') {
            reload($.trim(String($(this).val() || '')));
        }
    });

    $('#user-cancel').on('click', closeForm);

    form.on('submit(user-save)', function (data) {
        var $btn = $(data.elem).prop('disabled', true).addClass('layui-btn-disabled');

        $.ajax({
            url: '/admin/store/user/save',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data.field),
            success: function (res) {
                if (res && res.ok) {
                    layer.msg(res.message || '保存成功', { icon: 1 });
                    closeForm();
                    reload($.trim(String($('#user-keyword').val() || '')));
                    return;
                }
                layer.msg((res && res.error) || '保存失败', { icon: 2 });
            },
            error: function (xhr) {
                var message = '保存失败，请稍后重试';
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

    table.on('tool(user-table)', function (obj) {
        var data = obj.data;

        if (obj.event === 'edit') {
            openForm(data);
            return;
        }

        if (obj.event === 'delete') {
            layer.confirm('确定删除用户「' + data.username + '」吗？', { icon: 3, title: '删除确认' }, function (confirmIndex) {
                $.ajax({
                    url: '/admin/store/user/delete/' + data.id,
                    type: 'POST',
                    success: function (res) {
                        if (res && res.ok) {
                            layer.msg(res.message || '删除成功', { icon: 1 });
                            reload($.trim(String($('#user-keyword').val() || '')));
                        } else {
                            layer.msg((res && res.error) || '删除失败', { icon: 2 });
                        }
                    },
                    error: function (xhr) {
                        var message = '删除失败，请稍后重试';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            message = xhr.responseJSON.error;
                        }
                        layer.msg(message, { icon: 2 });
                    }
                });
                layer.close(confirmIndex);
            });
        }
    });
});
