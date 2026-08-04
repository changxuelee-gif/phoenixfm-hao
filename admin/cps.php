<?php
$title = '淘宝客素材';
include './head.php';

// 查找CPS分组（通过关键词匹配）
$cps_keywords = ['CPS', '淘宝客', '京东', '推广', '佣金', '返利'];
$cps_group_id = 0;
$cps_group_name = '';
$grouplists = $DB->query("SELECT * FROM `lylme_groups` ORDER BY `group_order` ASC");
while ($g = $DB->fetch($grouplists)) {
    foreach ($cps_keywords as $kw) {
        if (strpos($g['group_name'], $kw) !== false) {
            $cps_group_id = $g['group_id'];
            $cps_group_name = $g['group_name'];
            break;
        }
    }
    if ($cps_group_id > 0) break;
}

// 获取CPS分组下的所有链接
$cps_links = array();
if ($cps_group_id > 0) {
    $result = $DB->query("SELECT * FROM `lylme_links` WHERE `group_id` = {$cps_group_id} AND `link_status` = 1 ORDER BY `link_order` ASC");
    while ($row = $DB->fetch($result)) {
        $cps_links[] = $row;
    }
}
?>
<main class="lyear-layout-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="mdi mdi-shopping"></i> 淘宝客素材管理</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($cps_group_id == 0): ?>
                        <div class="alert alert-warning">
                            <i class="mdi mdi-alert"></i> 未找到CPS分组！请先在「分组管理」中创建名称包含"CPS"、"淘宝客"、"京东"、"推广"等关键词的分组。
                        </div>
                        <?php else: ?>
                        <p class="text-muted">当前CPS分组：<strong><?php echo htmlspecialchars($cps_group_name); ?></strong>（ID: <?php echo $cps_group_id; ?>）</p>
                        <hr>

                        <!-- 添加素材表单 -->
                        <h5>添加新素材</h5>
                        <form id="addCpsForm" onsubmit="return addCpsMaterial();">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>*商品名称:</label>
                                        <input type="text" class="form-control" name="cps_name" placeholder="商品/服务名称" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>*推广链接:</label>
                                        <input type="text" class="form-control" name="cps_promo_url" placeholder="带追踪参数的推广链接" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>*商品图片:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="cps_product_img" id="cps_img_url" placeholder="图片URL" required>
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" onclick="$('#cps_file').click();">上传</button>
                                            </span>
                                        </div>
                                        <input type="file" id="cps_file" onchange="uploadCpsImg()" accept="image/png, image/jpeg, image/gif" style="display:none">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>平台:</label>
                                        <select class="form-control" name="cps_platform">
                                            <option value="taobao">淘宝客</option>
                                            <option value="jd">京东联盟</option>
                                            <option value="pdd">拼多多</option>
                                            <option value="other">其他</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>原价:</label>
                                        <input type="text" class="form-control" name="cps_original_price" placeholder="如: 199">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>券后价:</label>
                                        <input type="text" class="form-control" name="cps_coupon_price" placeholder="如: 149">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>优惠券金额:</label>
                                        <input type="text" class="form-control" name="cps_coupon_amount" placeholder="如: 50">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>佣金比例:</label>
                                        <input type="text" class="form-control" name="cps_commission" placeholder="如: 10%">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>链接URL（可选，用于前台展示）:</label>
                                        <input type="text" class="form-control" name="cps_url" placeholder="商品落地页链接">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary" id="btn_add_cps"><i class="mdi mdi-plus"></i> 添加素材</button>
                        </form>

                        <hr>

                        <!-- 素材列表 -->
                        <h5>已有素材（<?php echo count($cps_links); ?> 个）</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th style="width:60px">图片</th>
                                        <th>名称</th>
                                        <th>平台</th>
                                        <th>价格</th>
                                        <th>优惠券</th>
                                        <th>佣金</th>
                                        <th style="width:120px">操作</th>
                                    </tr>
                                </thead>
                                <tbody id="cpsTableBody">
                                    <?php foreach ($cps_links as $link): ?>
                                    <tr id="cps_row_<?php echo $link['id']; ?>">
                                        <td>
                                            <?php if (!empty($link['cps_product_img'])): ?>
                                            <img src="<?php echo htmlspecialchars($link['cps_product_img']); ?>" style="width:40px;height:40px;object-fit:cover;border-radius:4px;" onerror="this.src='/assets/img/default-icon.png'">
                                            <?php else: ?>
                                            <span class="text-muted">无图</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars(strip_tags($link['name'])); ?></td>
                                        <td>
                                            <?php
                                            $platform_map = ['taobao' => '淘宝', 'jd' => '京东', 'pdd' => '拼多多', 'other' => '其他'];
                                            echo isset($platform_map[$link['cps_platform']]) ? $platform_map[$link['cps_platform']] : '-';
                                            ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($link['cps_coupon_price'])): ?>
                                            <span style="color:#ff4d4f;font-weight:bold;">¥<?php echo htmlspecialchars($link['cps_coupon_price']); ?></span>
                                            <?php if (!empty($link['cps_original_price'])): ?>
                                            <br><small style="color:#999;text-decoration:line-through;">¥<?php echo htmlspecialchars($link['cps_original_price']); ?></small>
                                            <?php endif; ?>
                                            <?php else: ?>
                                            -
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo !empty($link['cps_coupon_amount']) ? '¥' . htmlspecialchars($link['cps_coupon_amount']) : '-'; ?></td>
                                        <td><?php echo !empty($link['cps_commission']) ? htmlspecialchars($link['cps_commission']) : '-'; ?></td>
                                        <td>
                                            <a href="./link.php?set=edit&id=<?php echo $link['id']; ?>" class="btn btn-xs btn-default" title="编辑"><i class="mdi mdi-pencil"></i></a>
                                            <button class="btn btn-xs btn-danger" onclick="delCpsMaterial(<?php echo $link['id']; ?>)" title="删除"><i class="mdi mdi-delete"></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<link href="/assets/admin/js/jquery-confirm.min.css" type="text/css" rel="stylesheet" />

<?php
include './footer.php';
?>
<script src="/assets/admin/js/jquery-confirm.min.js" type="application/javascript"></script>
<script src="/assets/admin/js/bootstrap-notify.min.js" type="application/javascript"></script>
<script>
// 提示消息
function cpsNotify(msg, type) {
    type = type || 'info';
    $.notify({ message: msg }, { type: type, delay: 2000, placement: { from: 'top', align: 'center' } });
}

// 上传CPS商品图片
function uploadCpsImg() {
    var formData = new FormData();
    formData.append("file", $("#cps_file")[0].files[0]);
    $.ajax({
        method: 'POST',
        url: '/include/file.php',
        data: formData,
        timeout: 20000,
        cache: false,
        processData: false,
        contentType: false,
        dataType: "JSON",
        success: function (data) {
            if (data.code == '200') {
                cpsNotify(data.msg, 'success');
                $("#cps_img_url").val(data.url);
            } else {
                cpsNotify(data.msg, 'danger');
            }
        },
        error: function () {
            cpsNotify('服务器错误', 'danger');
        }
    });
}

// 添加CPS素材
function addCpsMaterial() {
    var formData = {
        name: $('input[name="cps_name"]').val(),
        url: $('input[name="cps_url"]').val() || $('input[name="cps_promo_url"]').val(),
        cps_platform: $('select[name="cps_platform"]').val(),
        cps_product_img: $('input[name="cps_product_img"]').val(),
        cps_original_price: $('input[name="cps_original_price"]').val(),
        cps_coupon_price: $('input[name="cps_coupon_price"]').val(),
        cps_coupon_amount: $('input[name="cps_coupon_amount"]').val(),
        cps_commission: $('input[name="cps_commission"]').val(),
        cps_promo_url: $('input[name="cps_promo_url"]').val(),
        group_id: <?php echo $cps_group_id; ?>
    };

    if (!formData.name || !formData.cps_product_img || !formData.cps_promo_url) {
        cpsNotify('请填写商品名称、商品图片和推广链接', 'warning');
        return false;
    }

    var $btn = $('#btn_add_cps');
    $btn.prop('disabled', true).text('提交中...');
    $.ajax({
        url: "ajax_cps.php?submit=add",
        method: "POST",
        data: formData,
        dataType: "json",
        success: function (data) {
            $btn.prop('disabled', false).text('+ 添加素材');
            if (data.code == 200) {
                cpsNotify(data.msg, 'success');
                setTimeout(function() { location.reload(); }, 1000);
            } else {
                cpsNotify(data.msg, 'danger');
            }
        },
        error: function () {
            $btn.prop('disabled', false).text('+ 添加素材');
            cpsNotify('服务器错误', 'danger');
        }
    });
    return false;
}

// 删除CPS素材
function delCpsMaterial(id) {
    $.confirm({
        title: '确认删除',
        content: '确定要删除这个素材吗？',
        buttons: {
            confirm: {
                text: '删除',
                btnClass: 'btn-danger',
                action: function () {
                    $.ajax({
                        url: "ajax_cps.php?submit=del",
                        method: "POST",
                        data: { id: id },
                        dataType: "json",
                        success: function (data) {
                            if (data.code == 200) {
                                cpsNotify(data.msg, 'success');
                                $('#cps_row_' + id).fadeOut(300, function() { $(this).remove(); });
                            } else {
                                cpsNotify(data.msg, 'danger');
                            }
                        },
                        error: function () {
                            cpsNotify('服务器错误', 'danger');
                        }
                    });
                }
            },
            cancel: { text: '取消' }
        }
    });
}
</script>
