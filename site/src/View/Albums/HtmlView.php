<?php
namespace Dharma\Component\Gallery\Site\View\Albums;
defined('_JEXEC') or die;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Dharma\Component\Gallery\Site\Helper\GalleryHelper as H;
class HtmlView extends BaseHtmlView
{
 public $filetree=[]; public $items=[]; public $tabItems=[]; public $children=[]; public $pagination; public $album; public $category; public $params=[]; public $pageHeading; public $parent; public $albumsLayout='cards';
 public function display($tpl=null) {
  $app=Factory::getApplication(); $input=$app->getInput(); $menu=$app->getMenu()->getActive(); $menuParams=$menu && ($menu->query['option']??'')==='com_dharmagallery' ? $menu->getParams() : null; $factory=$app->bootComponent('com_dharmagallery')->getMVCFactory();
  
  $model=$this->getModel(); $parent=(int)$model->getState('filter.parent_id');
  if ($parent && !H::visibleAlbum($parent)) { throw new \RuntimeException(Text::_('COM_DHARMAGALLERY_NOT_FOUND'),404); }
  $this->parent=$parent ? $model->getAlbum($parent) : null;
  $compParams=ComponentHelper::getParams('com_dharmagallery');
  $menuLayout=$menuParams ? (string)$menuParams->get('albums_layout','') : '';
  $this->albumsLayout=$this->getLayout()==='tabs' ? 'tabs' : ($menuLayout!=='' ? $menuLayout : (string)$compParams->get('albums_layout','cards'));
  if ($this->getLayout() === 'tree') {
   $this->filetree=$factory->createModel('Filetree','Site',['ignore_request'=>true])->getTree($parent);
   $this->parent=$this->filetree['parent'];
  } else {
   if ($this->albumsLayout === 'tabs') {
    $model->setState('list.limit', 100);
    $model->setState('list.start', 0);
   }
   $this->items=$model->getItems(); $this->pagination=$model->getPagination();
   if ($this->albumsLayout === 'tabs' && $this->items) {
    $this->tabItems=$model->getTabItems(array_map(static fn ($a): int => (int)$a->id, $this->items));
   }
  }
  $parentParams = ($this->parent && !empty($this->parent->params))
   ? (is_array($this->parent->params) ? $this->parent->params : (json_decode((string)$this->parent->params, true) ?: []))
   : [];
  $this->params=H::settings($parentParams);
  $this->pageHeading=$parent?(H::albums()[$parent]->title??''):Text::_($this->getLayout()==='tree'?'COM_DHARMAGALLERY_MENU_FILETREE':'COM_DHARMAGALLERY_ALBUMS');

  $sameMenu=$menu && ($menu->query['option']??'')==='com_dharmagallery' && ($menu->query['view']??'')==='albums' && (!(int)$input->getInt('id') || (int)($menu->query['id']??0)===$input->getInt('id'));
  if ($sameMenu) { $heading=trim((string)$menuParams->get('page_heading','')); $this->pageHeading=$heading!==''?$heading:$menu->title; }
  if (!$sameMenu) { $app->getPathway()->addItem($this->pageHeading); }
  $title=$sameMenu?trim((string)$menuParams->get('page_title','')):''; $this->getDocument()->setTitle($title!==''?$title:$this->pageHeading);
  $assetItems=$this->albumsLayout==='tabs' ? $this->tabItems : $this->items;
  $hasImages=count(array_filter($assetItems, static fn ($i): bool => ($i->type??'')==='image'))>0;
  $viewer=H::viewer($this->params, $this->getDocument());
  $this->params['viewer']=$viewer;
  H::assets($this->getDocument(), $hasImages && (bool)($this->params['lightbox'] ?? true), $viewer);
  if ($this->albumsLayout === 'tabs') {
   $wa=$this->getDocument()->getWebAssetManager();
   $wa->getRegistry()->addExtensionRegistryFile('com_dharmagallery');
   $wa->useStyle('com_dharmagallery.tabs')->useScript('com_dharmagallery.tabs');
  }
  return parent::display($tpl);
 }
}
