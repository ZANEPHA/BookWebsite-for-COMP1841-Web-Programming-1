<div id="divAuthorList">
    <div class="table-responsive">
        <table class="table text-nowrap align-middle">
            <thead class="table-info">
                <tr>
                    <th scope="col">No.</th>
                    <th scope="col">Full Name</th>
                    <th scope="col">Email</th>
                    <?php if (isAdmin()): ?>
                        <th scope="col">Action</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($authorList)): ?>
                    <?php foreach ($authorList as $author): ?>
                        <tr>
                            <td><?= htmlspecialchars($author['id']) ?></td>
                            <td><?= htmlspecialchars($author['full_name']) ?></td>
                            <td><?= htmlspecialchars($author['email']) ?></td>
                            <?php if (isAdmin()): ?>
                                <td class="text-nowrap">
                                    <a href="<?= ROOT_URL ?>author/edit/<?= $author['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                                    <?php if (strcasecmp($author['email'], MAIL_USERNAME) !== 0): ?>
                                        <button type="button" onclick="openDeleteConfirm(<?= $author['id'] ?>);" class="btn btn-danger btn-sm">Delete</button>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= isAdmin() ? 4 : 3 ?>" class="text-center text-muted">Không có tác giả nào</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function openDeleteConfirm(id) {
        $.ajax({
            url: "<?= ROOT_URL ?>author/delete/" + id,
            type: "GET",
            dataType: "json",
            beforeSend: function() {
                console.log("Đang gửi yêu cầu...");
            },
            success: function(response) {
                console.log("Kết quả:", response);
                if (response.success) {
                    openModal("Confirm Delete Your Fellow Book Reviewer", response.html);
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Lỗi:", error);
                console.log("Chi tiết:", xhr.responseText);
            },
            complete: function() {
                console.log("Hoàn tất AJAX request");
            },
            timeout: 10000
        });
    }

    function deleteAuthor(id) {
        $.ajax({
            url: "<?= ROOT_URL ?>author/deleteById/" + id,
            type: "POST",
            dataType: "json",
            beforeSend: function() {
                console.log("Đang gửi yêu cầu...");
            },
            success: function(response) {
                if (response.success) {
                    closeModal();
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error("Lỗi:", error);
                console.log("Chi tiết:", xhr.responseText);
            },
            complete: function() {
                console.log("Hoàn tất AJAX request");
            },
            timeout: 10000
        });
    }
</script>