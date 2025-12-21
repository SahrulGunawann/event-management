<?php


namespace Google\Service\ShoppingContent;

class MinimumOrderValueTable extends \Google\Collection
{
  protected $collection_key = 'storeCodeSetWithMovs';
  protected $storeCodeSetWithMovsType = MinimumOrderValueTableStoreCodeSetWithMov::class;
  protected $storeCodeSetWithMovsDataType = 'array';

  
  public function setStoreCodeSetWithMovs($storeCodeSetWithMovs)
  {
    $this->storeCodeSetWithMovs = $storeCodeSetWithMovs;
  }
  
  public function getStoreCodeSetWithMovs()
  {
    return $this->storeCodeSetWithMovs;
  }
}


class_alias(MinimumOrderValueTable::class, 'Google_Service_ShoppingContent_MinimumOrderValueTable');
