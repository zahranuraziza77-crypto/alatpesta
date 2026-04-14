<?php if (isset($_SESSION['success'])) { ?>
    <div style="
        background: #d4edda;
        color: #155724;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        border: 1px solid #c3e6cb;
    ">
        <?= $_SESSION['success']; ?>
    </div>
<?php unset($_SESSION['success']); } ?>