<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedGrid extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $borderStyleType = AppsDynamiteSharedBorderStyle::class;
  protected $borderStyleDataType = '';
  public $borderStyle;
  
  public $columnCount;
  protected $itemsType = AppsDynamiteSharedGridGridItem::class;
  protected $itemsDataType = 'array';
  public $items;
  protected $onClickType = AppsDynamiteSharedOnClick::class;
  protected $onClickDataType = '';
  public $onClick;
  
  public $title;

  
  public function setBorderStyle(AppsDynamiteSharedBorderStyle $borderStyle)
  {
    $this->borderStyle = $borderStyle;
  }
  
  public function getBorderStyle()
  {
    return $this->borderStyle;
  }
  
  public function setColumnCount($columnCount)
  {
    $this->columnCount = $columnCount;
  }
  
  public function getColumnCount()
  {
    return $this->columnCount;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setOnClick(AppsDynamiteSharedOnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(AppsDynamiteSharedGrid::class, 'Google_Service_CloudSearch_AppsDynamiteSharedGrid');
