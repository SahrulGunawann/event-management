<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageColumns extends \Google\Collection
{
  protected $collection_key = 'columnItems';
  protected $columnItemsType = AppsDynamiteStorageColumnsColumn::class;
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


class_alias(AppsDynamiteStorageColumns::class, 'Google_Service_CloudSearch_AppsDynamiteStorageColumns');
