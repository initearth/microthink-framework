layui.use(['form', 'layer', 'jquery'], function () {
    var form = layui.form;
    var layer = layui.layer;
    var $ = layui.$;

    var $header = $('#site-header');
    var $backTop = $('#back-top');
    var $navLinks = $('.site-nav a');
    var sectionIds = ['top', 'campaign', 'brand', 'best', 'new', 'featured', 'contact'];

    function charLength(value) {
        return Array.from(value || '').length;
    }

    function escapeHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function (ch) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
        });
    }

    /* 顶部栏状态与导航高亮 */
    function syncScrollState() {
        var top = $(window).scrollTop();
        $header.toggleClass('is-scrolled', top > 40);
        $backTop.toggleClass('is-visible', top > 360);

        var activeId = 'top';
        for (var i = 0; i < sectionIds.length; i++) {
            var $section = $('#' + sectionIds[i]);
            if ($section.length && $section.offset().top - 140 <= top) {
                activeId = sectionIds[i];
            }
        }

        $navLinks.each(function () {
            $(this).toggleClass('is-active', $(this).attr('href') === '#' + activeId);
        });

        $('.mobile-tabbar a:not(.tab-top)').each(function () {
            $(this).toggleClass('is-active', $(this).attr('href') === '#' + activeId);
        });
    }

    $(window).on('scroll', syncScrollState);
    syncScrollState();

    /* 移动端菜单 */
    $('#menu-toggle').on('click', function () {
        $header.toggleClass('is-menu-open');
    });

    $navLinks.on('click', function () {
        $header.removeClass('is-menu-open');
    });

    $backTop.on('click', function () {
        $('html, body').animate({ scrollTop: 0 }, 350);
    });

    /* 右下角微信咨询 */
    var $wechatPopover = $('#wechat-popover');
    var $wechatBtn = $('#wechat-toggle');

    function toggleWechat(show) {
        var visible = typeof show === 'boolean' ? show : $wechatPopover.prop('hidden');
        $wechatPopover.prop('hidden', !visible);
        $wechatBtn.toggleClass('is-active', visible).attr('aria-expanded', visible ? 'true' : 'false');
    }

    $wechatBtn.on('click', function (e) {
        e.stopPropagation();
        toggleWechat();
    });

    $('[data-wechat-open]').on('click', function () {
        toggleWechat(true);
    });

    $(document).on('click', function (e) {
        if (!$wechatPopover.prop('hidden') && !$(e.target).closest('.site-float-tools').length && !$(e.target).is('[data-wechat-open]')) {
            toggleWechat(false);
        }
    });

    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            toggleWechat(false);
        }
    });

    $('#wechat-copy').on('click', function () {
        var text = $('#wechat-id-text').text();
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function () {
                layer.msg('微信号已复制', { icon: 1 });
            });
        }
    });

    /* 产品搜索 */
    var $searchPanel = $('#search-panel');
    var $searchInput = $('#product-search');
    var $searchableCards = $('.product-card, .feature-card');

    function toggleSearch(show) {
        $searchPanel.prop('hidden', !show);
        if (show) {
            $searchInput.trigger('focus');
        } else {
            $searchInput.val('');
            filterProducts('');
        }
    }

    function filterProducts(keyword) {
        var query = $.trim(keyword).toLowerCase();
        var visible = 0;

        $searchableCards.each(function () {
            var text = ($(this).attr('data-search') || '').toLowerCase();
            var matched = query === '' || text.indexOf(query) !== -1;
            $(this).toggle(matched);
            if (matched) {
                visible++;
            }
        });

        $('#search-empty').prop('hidden', !(query !== '' && visible === 0));
    }

    $('#search-toggle').on('click', function () {
        toggleSearch($searchPanel.prop('hidden'));
    });

    $('#search-close').on('click', function () {
        toggleSearch(false);
    });

    $searchInput.on('input', function () {
        filterProducts($(this).val());
    });

    /* 首屏轮播 */
    var $slides = $('.hero-slide');
    var $dots = $('#hero-dots button');
    var slideIndex = 0;
    var heroTimer = null;

    function showSlide(index) {
        slideIndex = (index + $slides.length) % $slides.length;
        $slides.removeClass('is-active').eq(slideIndex).addClass('is-active');
        $dots.removeClass('is-active').eq(slideIndex).addClass('is-active');
        $('#hero-current').text(('0' + (slideIndex + 1)).slice(-2));
    }

    function startHeroAutoplay() {
        stopHeroAutoplay();
        heroTimer = setInterval(function () {
            showSlide(slideIndex + 1);
        }, 6000);
    }

    function stopHeroAutoplay() {
        if (heroTimer) {
            clearInterval(heroTimer);
            heroTimer = null;
        }
    }

    $('#hero-prev').on('click', function () {
        showSlide(slideIndex - 1);
        startHeroAutoplay();
    });

    $('#hero-next').on('click', function () {
        showSlide(slideIndex + 1);
        startHeroAutoplay();
    });

    $dots.on('click', function () {
        showSlide(parseInt($(this).attr('data-index'), 10) || 0);
        startHeroAutoplay();
    });

    $('#hero').on('mouseenter', stopHeroAutoplay).on('mouseleave', startHeroAutoplay);
    if ($slides.length > 1) {
        startHeroAutoplay();
    }

    /* 产品咨询预填 */
    $('.product-consult').on('click', function () {
        var product = $(this).attr('data-product') || '';
        $('#title').val('产品咨询：' + product);
        $('#saytext').val('您好，我想了解「' + product + '」的详细信息与购买方式。');
        $('#saytext-count').text(charLength($('#saytext').val()));

        var $bid = $('#bid');
        $bid.find('option').each(function () {
            if ($(this).text().indexOf('产品咨询') !== -1) {
                $bid.val($(this).val());
                return false;
            }
        });
        form.render('select');

        $('html, body').animate({ scrollTop: $('#contact').offset().top - 70 }, 400);
        setTimeout(function () {
            $('#title').trigger('focus');
        }, 420);
    });

    /* 专题文章弹窗 */
    $('.article-read').on('click', function () {
        var title = $(this).attr('data-title') || '专题详情';
        var content = $(this).attr('data-content') || '';
        layer.open({
            type: 1,
            title: escapeHtml(title),
            area: ['520px', 'auto'],
            maxWidth: '92%',
            shadeClose: true,
            content: '<div style="padding: 20px 24px; line-height: 1.9; color: #444; font-size: 14px;">'
                + escapeHtml(content) + '</div>'
        });
    });

    /* 留言表单 */
    var $form = $('#contact-form');
    var $saytext = $('#saytext');
    var $count = $('#saytext-count');
    var $submit = $('.contact-submit');
    var submitting = false;
    var loadingIndex = 0;

    function updateCounter() {
        $count.text(charLength($saytext.val()));
    }

    form.verify({
        mtitle: function (value) {
            if (charLength(value) > 200) {
                return '标题不能超过 200 个字符';
            }
        },
        mcontent: function (value) {
            if (charLength(value) > 5000) {
                return '内容不能超过 5000 个字符';
            }
        },
        memail: function (value) {
            if (value !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                return '邮箱格式不正确';
            }
        }
    });

    updateCounter();
    $saytext.on('input', updateCounter);

    $form.on('reset', function () {
        setTimeout(function () {
            updateCounter();
            form.render('select');
        }, 0);
    });

    form.on('submit(contact-submit)', function (data) {
        if (submitting) {
            return false;
        }

        submitting = true;
        $submit.prop('disabled', true).addClass('layui-btn-disabled');
        loadingIndex = layer.load(2, { shade: 0.2 });

        $.ajax({
            url: data.form.action || '/feedback',
            type: 'POST',
            contentType: 'application/json; charset=utf-8',
            dataType: 'json',
            data: JSON.stringify(data.field),
            success: function (res) {
                if (res && res.ok) {
                    layer.msg(res.message || '提交成功，感谢您的反馈', { icon: 1 });
                    $form[0].reset();
                    updateCounter();
                    form.render();
                    return;
                }
                layer.msg((res && res.error) || '提交失败，请稍后重试', { icon: 2 });
            },
            error: function (xhr) {
                var message = '提交失败，请稍后重试';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }
                layer.msg(message, { icon: 2 });
            },
            complete: function () {
                if (loadingIndex) {
                    layer.close(loadingIndex);
                    loadingIndex = 0;
                }
                submitting = false;
                $submit.prop('disabled', false).removeClass('layui-btn-disabled');
            }
        });

        return false;
    });
});
