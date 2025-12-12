<div class="d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 100px);">
    <div class="card p-4 card-cafe" style="width:380px">
        <h4 class="mb-3">Login Kasir</h4>
        <?php if(!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
        <form method="post" action="index.php?p=login">
        <div class="mb-2"><input required class="form-control" name="username" placeholder="username"></div>
        <div class="mb-3"><input required type="password" class="form-control" name="password" placeholder="password"></div>
        <div class="d-grid"><button class="btn btn-dark">Masuk</button></div>
        </form>
    </div>
</div>