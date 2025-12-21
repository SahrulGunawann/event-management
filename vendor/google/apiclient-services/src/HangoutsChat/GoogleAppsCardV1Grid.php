<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Grid extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $borderStyleType = GoogleAppsCardV1BorderStyle::class;
  protected $borderStyleDataType = '';
  
  public $columnCount;
  protected $itemsType = GoogleAppsCardV1GridItem::class;
  protected $itemsDataType = 'array';
  protected $onClickType = GoogleAppsCardV1OnClick::class;
  protected $onClickDataType = '';
  
  public $title;

  
  public function setBorderStyle(GoogleAppsCardV1BorderStyle $borderStyle)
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
  
  public function setOnClick(GoogleAppsCardV1OnClick $onClick)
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


class_alias(GoogleAppsCardV1Grid::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Grid');
