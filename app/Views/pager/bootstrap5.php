<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * Bootstrap 5 pagination template for CodeIgniter 4.
 *
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(2);

// Determine current page and total pages for proper prev/next (±1 page)
$currentPage = 0;
$pageCount   = $pager->getPageCount();
foreach ($pager->links() as $link) {
    if ($link['active']) {
        $currentPage = (int) $link['title'];
        break;
    }
}

// Build prev/next URLs from the links array (page ±1)
$allLinks = [];
foreach ($pager->links() as $link) {
    $allLinks[(int) $link['title']] = $link['uri'];
}

// If the ±1 page isn't in the visible links, compute its URI from an existing one
$prevPageUri = null;
$nextPageUri = null;

if ($currentPage > 1) {
    if (isset($allLinks[$currentPage - 1])) {
        $prevPageUri = $allLinks[$currentPage - 1];
    } else {
        // Derive from current page URL by replacing page number
        $prevPageUri = $pager->getPrevious() ?: $pager->getFirst();
    }
}

if ($currentPage < $pageCount) {
    if (isset($allLinks[$currentPage + 1])) {
        $nextPageUri = $allLinks[$currentPage + 1];
    } else {
        $nextPageUri = $pager->getNext() ?: $pager->getLast();
    }
}
?>

<?php if ($pageCount > 1): ?>
<nav aria-label="<?= lang('Pager.pageNavigation') ?>">
    <ul class="pagination pagination-lg justify-content-center mb-0">
        <!-- First page -->
        <?php if ($currentPage > 1): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="<?= lang('Pager.first') ?>">
                <span aria-hidden="true"><i class="fas fa-angle-double-left"></i></span>
            </a>
        </li>
        <?php else: ?>
        <li class="page-item disabled">
            <span class="page-link"><i class="fas fa-angle-double-left"></i></span>
        </li>
        <?php endif; ?>

        <!-- Previous page (current - 1) -->
        <?php if ($prevPageUri): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $prevPageUri ?>" aria-label="<?= lang('Pager.previous') ?>">
                <span aria-hidden="true"><i class="fas fa-angle-left"></i></span>
            </a>
        </li>
        <?php else: ?>
        <li class="page-item disabled">
            <span class="page-link"><i class="fas fa-angle-left"></i></span>
        </li>
        <?php endif; ?>

        <!-- Page numbers -->
        <?php foreach ($pager->links() as $link): ?>
        <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
            <a class="page-link" href="<?= $link['uri'] ?>"><?= $link['title'] ?></a>
        </li>
        <?php endforeach; ?>

        <!-- Next page (current + 1) -->
        <?php if ($nextPageUri): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $nextPageUri ?>" aria-label="<?= lang('Pager.next') ?>">
                <span aria-hidden="true"><i class="fas fa-angle-right"></i></span>
            </a>
        </li>
        <?php else: ?>
        <li class="page-item disabled">
            <span class="page-link"><i class="fas fa-angle-right"></i></span>
        </li>
        <?php endif; ?>

        <!-- Last page -->
        <?php if ($currentPage < $pageCount): ?>
        <li class="page-item">
            <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="<?= lang('Pager.last') ?>">
                <span aria-hidden="true"><i class="fas fa-angle-double-right"></i></span>
            </a>
        </li>
        <?php else: ?>
        <li class="page-item disabled">
            <span class="page-link"><i class="fas fa-angle-double-right"></i></span>
        </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>