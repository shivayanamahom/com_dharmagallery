<?php
defined('_JEXEC') or die;

use Dharma\Component\Gallery\Site\Helper\GalleryHelper as H;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

$settings  = H::settings($this->params);
$columns   = in_array((int) ($settings['columns'] ?? 3), [2, 3, 4, 6], true) ? (int) $settings['columns'] : 3;
$colClass  = 'row-cols-1 row-cols-sm-2 row-cols-lg-' . $columns;
$counts    = [];
$hasImages = false;

foreach ($this->tabItems as $item) {
    $aid          = (int) $item->album_id;
    $counts[$aid] = ($counts[$aid] ?? 0) + 1;
    $hasImages    = $hasImages || ($item->type ?? '') === 'image';
}

$totalCount = count($this->tabItems);
?>
<div class="com-dharmagallery com-dharmagallery--tabs mt-4">
    <h1 class="mb-4"><?php echo $this->escape($this->pageHeading); ?></h1>
    <?php if (!empty($this->parent->introtext)) : ?>
        <div class="dg-album-intro mb-4"><?php echo HTMLHelper::_('content.prepare', $this->parent->introtext, '', 'com_dharmagallery.album'); ?></div>
    <?php endif; ?>

    <?php if (!$this->items || !$this->tabItems) : ?>
        <p><?php echo Text::_('COM_DHARMAGALLERY_EMPTY'); ?></p>
    <?php else : ?>
        <div class="dg-tabs nav nav-pills flex-wrap gap-2 mb-4" role="tablist" data-dg-tabs>
            <button
                type="button"
                class="nav-link dg-tab active"
                role="tab"
                aria-selected="true"
                data-dg-tab="all"
            >
                <?php echo Text::_('COM_DHARMAGALLERY_ALL'); ?>
                <span class="dg-tab-count"><?php echo $totalCount; ?></span>
            </button>
            <?php foreach ($this->items as $album) :
                $aid   = (int) $album->id;
                $count = $counts[$aid] ?? 0;
                if ($count === 0) {
                    continue;
                }
            ?>
                <button
                    type="button"
                    class="nav-link dg-tab"
                    role="tab"
                    aria-selected="false"
                    data-dg-tab="<?php echo $aid; ?>"
                >
                    <?php echo $this->escape($album->title); ?>
                    <span class="dg-tab-count"><?php echo $count; ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="row <?php echo $colClass; ?> g-4" data-dg-tab-grid>
            <?php foreach ($this->tabItems as $item) :
                $layout = ($item->type ?? 'image') === 'image' ? 'image' : 'file';
                $p      = array_merge($this->params, ['album_id' => (int) ($this->parent->id ?? 0)]);
            ?>
                <div class="col" data-dg-album="<?php echo (int) $item->album_id; ?>">
                    <?php echo H::layout($layout, ['item' => $item, 'params' => $p]); ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($hasImages && $settings['lightbox'] && ($settings['viewer'] ?? 'bootstrap') === 'bootstrap') : ?>
            <?php echo H::layout('lightbox', []); ?>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!empty($this->parent->description)) : ?>
        <div class="dg-album-fulltext mt-4"><?php echo HTMLHelper::_('content.prepare', $this->parent->description, '', 'com_dharmagallery.album'); ?></div>
    <?php endif; ?>
</div>
