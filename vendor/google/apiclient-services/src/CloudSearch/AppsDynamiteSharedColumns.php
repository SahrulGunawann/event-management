<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedColumns extends \Google\Collection
{
  protected $collection_key = 'columnItems';
  protected $columnItemsType = AppsDynamiteSharedColumnsColumn::class;
  protected $columnItemsDataType = 'array';
  public $columnItems;
  
  public $wrapStyle;

  
  public function setColumnItems($columnItems)
  {
    $this->columnItems = $columnItems;
  }
  
  public function getColumnItems()
  {
    return $this->columnItems;
  }
  
  public function setWrapStyle($wrapStyle)
  {
    $this->wrapStyle = $wrapStyle;
  }
  
  public function getWrapStyle()
  {
    return $this->wrapStyle;
  }
}


class_alias(AppsDynamiteSharedColumns::class, 'Google_Service_CloudSearch_AppsDynamiteSharedColumns');
