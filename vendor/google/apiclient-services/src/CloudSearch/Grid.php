<?php


namespace Google\Service\CloudSearch;

class Grid extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $borderStyleType = BorderStyle::class;
  protected $borderStyleDataType = '';
  protected $itemsType = GridItem::class;
  protected $itemsDataType = 'array';
  
  public $numColumns;
  protected $onClickType = OnClick::class;
  protected $onClickDataType = '';
  
  public $title;

  
  public function setBorderStyle(BorderStyle $borderStyle)
  {
    $this->borderStyle = $borderStyle;
  }
  
  public function getBorderStyle()
  {
    return $this->borderStyle;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setNumColumns($numColumns)
  {
    $this->numColumns = $numColumns;
  }
  
  public function getNumColumns()
  {
    return $this->numColumns;
  }
  
  public function setOnClick(OnClick $onClick)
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


class_alias(Grid::class, 'Google_Service_CloudSearch_Grid');
