<style>
    .pagination-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 30px;
        gap: 5px;
        padding-bottom: 20px;
    }
    .pagination-link {
        padding: 8px 14px;
        background: #1e293b;
        color: #94a3b8;
        text-decoration: none;
        border-radius: 6px;
        border: 1px solid #334155;
        transition: 0.3s;
        font-size: 14px;
    }
    .pagination-link:hover {
        background: #334155;
        color: white;
    }
    .pagination-link.active {
        background: #06b6d4; /* તમારો Cyan એક્સેન્ટ કલર */
        color: #000;
        font-weight: bold;
        border-color: #06b6d4;
    }
    .pagination-info {
        color: #64748b;
        font-size: 13px;
        margin-right: 15px;
    }
    .disabled-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<!-- <?php if($total_pages > 1): ?>
<div class="pagination-container">
    <div class="pagination-info">
        Page <?= $page ?> of <?= $total_pages ?>
    </div>

    <a href="?page=<?= ($page > 1) ? ($page - 1) : 1 ?>" 
       class="pagination-link <?= ($page <= 1) ? 'disabled-link' : '' ?>">
       &laquo; Prev
    </a>

    <?php 
    // લૂપ ચલાવીને ૧ થી ટોટલ પેજ સુધીના નંબર બતાવવા
    for($i = 1; $i <= $total_pages; $i++): 
    ?>
        <a href="?page=<?= $i ?>" 
           class="pagination-link <?= ($i == $page) ? 'active' : '' ?>">
           <?= $i ?>
        </a>
     <?php endfor; ?> 

    <a href="?page=<?= ($page < $total_pages) ? ($page + 1) : $total_pages ?>" 
       class="pagination-link <?= ($page >= $total_pages) ? 'disabled-link' : '' ?>">
       Next &raquo;
    </a>
</div>
<?php endif; ?> -->
<?php if($total_pages > 1): ?>
<div style="display: flex; justify-content: center; gap: 8px; margin-top: 20px;">
    
    <a href="?page=<?= ($page > 1) ? ($page - 1) : 1 ?>" 
       style="padding: 8px 15px; background: #1e293b; color: white; text-decoration: none; border-radius: 5px; <?= ($page <= 1) ? 'opacity:0.5; pointer-events:none;' : '' ?>">
       &laquo; Prev
    </a>

    <?php for($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?= $i ?>" 
           style="padding: 8px 15px; text-decoration: none; border-radius: 5px; <?= ($i == $page) ? 'background:#06b6d4; color:black; font-weight:bold;' : 'background:#1e293b; color:white;' ?>">
           <?= $i ?>
        </a>
    <?php endfor; ?>

    <a href="?page=<?= ($page < $total_pages) ? ($page + 1) : $total_pages ?>" 
       style="padding: 8px 15px; background: #1e293b; color: white; text-decoration: none; border-radius: 5px; <?= ($page >= $total_pages) ? 'opacity:0.5; pointer-events:none;' : '' ?>">
       Next &raquo;
    </a>
</div>
<?php endif; ?>