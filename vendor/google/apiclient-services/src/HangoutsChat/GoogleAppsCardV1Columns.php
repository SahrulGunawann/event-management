<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Columns extends \Google\Collection
{
  protected $collection_key = 'columnItems';
  protected $columnItemsType = GoogleAppsCardV1Column::class;
  protected $columnItemsDataType = 'array';

  
  public function setColumnItems($columnItems)
  {
    $this->columnItems = $columnItems;
  }
  
  public function getColumnItems()
  {
    return $this->columnItems;
  }
}


class_alias(GoogleAppsCardV1Columns::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Columns');
