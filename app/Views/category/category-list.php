<?php
    $isAdmin = !empty($_SESSION['email']) 
        && defined('MAIL_USERNAME') 
        && strcasecmp($_SESSION['email'], MAIL_USERNAME) === 0;
?>

<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-info">
            <tr>
                <th scope="col">No.</th>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <?php if ($isAdmin): ?>
                    <th scope="col">Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <?php
                        $desc = $category['description'] ?? '';
                        $isLong = mb_strlen($desc) > 35;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($category['position']) ?></td>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-truncate" style="max-width: 180px;">
                                    <?= htmlspecialchars($desc) ?>
                                </span>
                                <?php if ($isLong): ?>
                                    <span class="badge bg-primary-transparent text-primary desc-tooltip"
                                          style="cursor: pointer;"
                                          data-bs-placement="top"
                                          data-bs-title="<?= htmlspecialchars($desc) ?>">
                                        Show more
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <?php if ($isAdmin): ?>
                            <td class="text-nowrap">
                                <button type="button" onclick="openDeleteConfirm(<?= $category['id'] ?>);" class="btn btn-danger btn-sm">Delete</button>
                                <a href="<?= ROOT_URL ?>category/edit/<?= $category['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $isAdmin ? 4 : 3 ?>" class="text-center text-muted">Không có danh mục nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Tooltip(document.body, {
            selector: '.desc-tooltip',
            trigger: 'hover'
        });
    });

    function openDeleteConfirm(id) {
        // openModal("Xóa thử", id);
        $.ajax({
            url: "<?= ROOT_URL ?>category/delete/" + id, // Đường dẫn đến API hoặc file server.
            type: "GET", // Hoặc "POST", "PUT", "DELETE"
            // data: { // Object dữ liệu gửi lên server ở dạng [key: value]
            //     id
            // },
            dataType: "json", // Kiểu dữ liệu server trả về: json, html, text, xml, script
            // contentType: "application/x-www-form-urlencoded; charset=UTF-8",
            beforeSend: function() {
                // Hàm gọi trước khi gửi request: thường hiện trạng thái Loading
                console.log("Đang gửi yêu cầu...");
            },
            success: function(response) {
                // Hàm gọi khi request thành công: Thường cập nhật lại dữ liệu hiển thị
                console.log("Kết quả:", response);
                if (response.success) {
                    openModal("Xóa thử", response.html);
                }
            },
            error: function(xhr, status, error) {
                // Khi có lỗi xảy ra: thường hiển thị lỗi trên modal hoặc thông báo lỗi
                console.error("Lỗi:", error);
                console.log("Chi tiết:", xhr.responseText);
            },
            complete: function() {
                // Hàm được gọi sau khi đã chạy tất cả các bước trên: Thường dùng để đóng trạng thái Loading, đóng Modal đang mở
                console.log("Hoàn tất AJAX request");
            },
            timeout: 10000 // Giới hạn thời gian (ms)
        });

    }

    function deleteCategory(id) {
        $.ajax({
            url: "<?= ROOT_URL ?>category/deleteById/" + id, // Đường dẫn đến API hoặc file server.
            type: "POST",
            dataType: "json", // Kiểu dữ liệu server trả về: json, html, text, xml, script
            beforeSend: function() {
                // Hàm gọi trước khi gửi request: thường hiện trạng thái Loading
                console.log("Đang gửi yêu cầu...");
            },
            success: function(response) {
                // Hàm gọi khi request thành công: Thường cập nhật lại dữ liệu hiển thị
                if (response.success) {
                    //=== Đónbg Modal ===//
                    closeModal();
                    //=== Load lại danh sách ===//
                    loadCategories();
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                // Khi có lỗi xảy ra: thường hiển thị lỗi trên modal hoặc thông báo lỗi
                console.error("Lỗi:", error);
                console.log("Chi tiết:", xhr.responseText);
            },
            complete: function() {
                // Hàm được gọi sau khi đã chạy tất cả các bước trên: Thường dùng để đóng trạng thái Loading, đóng Modal đang mở
                console.log("Hoàn tất AJAX request");
            },
            timeout: 10000 // Giới hạn thời gian (ms)
        });
    }

    function loadCategories() {
        $.ajax({
            url: "<?= ROOT_URL ?>category/getCategories/", // Đường dẫn đến API hoặc file server.
            type: "GET",
            dataType: "json", // Kiểu dữ liệu server trả về: json, html, text, xml, script
            beforeSend: function() {
                // Hàm gọi trước khi gửi request: thường hiện trạng thái Loading
                console.log("Đang gửi yêu cầu...");
            },
            success: function(response) {
                // Hàm gọi khi request thành công: Thường cập nhật lại dữ liệu hiển thị
                if (response.success) {
                    //=== Nhét HTML vào thẻ Div ===//
                    let divCategoryList = document.getElementById("divCategoryList");
                    if (divCategoryList) {
                        divCategoryList.innerHTML = response.html;
                    }
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                // Khi có lỗi xảy ra: thường hiển thị lỗi trên modal hoặc thông báo lỗi
                console.error("Lỗi:", error);
                console.log("Chi tiết:", xhr.responseText);
            },
            complete: function() {
                // Hàm được gọi sau khi đã chạy tất cả các bước trên: Thường dùng để đóng trạng thái Loading, đóng Modal đang mở
                console.log("Hoàn tất AJAX request");
            },
            timeout: 10000 // Giới hạn thời gian (ms)
        });
    }
</script>