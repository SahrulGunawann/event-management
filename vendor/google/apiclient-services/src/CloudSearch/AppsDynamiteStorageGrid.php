<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageGrid extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $borderStyleType = AppsDynamiteStorageBorderStyle::class;
  protected $borderStyleDataType = '';
  
  public $columnCount;
  protected $itemsType = AppsDynamiteStorageGridGridItem::class;
  protected $itemsDataType = 'array';
  protected $onClickType = AppsDynamiteStorageOnClick::class;
  protected $onClickDataType = '';
  
  public $title;

  
  public function setBorderStyle(AppsDynamiteStorageBorderStyle $borderStyle)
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
  
  public function setOnClick(AppsDynamiteStorageOnClick $onClick)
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


class_alias(AppsDynamiteStorageGrid::class, 'Google_Service_CloudSearch_AppsDynamiteStorageGrid');
