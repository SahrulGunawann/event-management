<?php


namespace Google\Service\CloudSearch;

class ItemCountByStatus extends \Google\Model
{
  
  public const STATUS_CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const STATUS_CODE_ERROR = 'ERROR';
  
  public const STATUS_CODE_MODIFIED = 'MODIFIED';
  
  public const STATUS_CODE_NEW_ITEM = 'NEW_ITEM';
  
  public const STATUS_CODE_ACCEPTED = 'ACCEPTED';
  
  public $count;
  
  public $indexedItemsCount;
  
  public $statusCode;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setIndexedItemsCount($indexedItemsCount)
  {
    $this->indexedItemsCount = $indexedItemsCount;
  }
  
  public function getIndexedItemsCount()
  {
    return $this->indexedItemsCount;
  }
  
  public function setStatusCode($statusCode)
  {
    $this->statusCode = $statusCode;
  }
  
  public function getStatusCode()
  {
    return $this->statusCode;
  }
}


class_alias(ItemCountByStatus::class, 'Google_Service_CloudSearch_ItemCountByStatus');
