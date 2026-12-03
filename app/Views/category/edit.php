
<div class="container-lg">
    <div class="row h-100">
        <div class="col-md-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-body p-5">
                    <p class="h5 fw-semibold mb-2 text-center">Category</p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">Tạo danh mục cho bài viết</p>

                    <form action="<?= ROOT_URL ?>category/update" method="POST">
                        <input type="hidden" name='id' value="<?= $cate['id'] ?>" />
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="name" class="form-label text-default">Name</label>
                                <input type="text" value="<?= htmlspecialchars($cate['name']) ?>" class="form-control form-control-lg" name="name" id="name" placeholder="Tên danh mục">
                            </div>
                            <div class="col-xl-12">
                                <label for="description" class="form-label text-default">Description</label>
                                <textarea rows="7" class="form-control form-control-lg" name="description" id="description" placeholder="Mô tả danh mục"><?= htmlspecialchars($cate['description']) ?></textarea>
                            </div>

                            <div class="col-xl-12 d-grid mt-2">
                                <button type="submit" class="btn btn-lg btn-primary">Update</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-body p-5">
                    <p class="h5 fw-semibold mb-2 text-center">Category List</p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">Danh mục đã tạo</p>
                    <div id="divCategoryList" class="table-responsive">
                        <?php
                            include ROOT_PATH . '/app/Views/category/category-list.php';
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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