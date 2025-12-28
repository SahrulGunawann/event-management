<?php


namespace Google\Service\ShoppingContent;

class ReturnaddressCustomBatchResponse extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = ReturnaddressCustomBatchResponseEntry::class;
  protected $entriesDataType = 'array';
  
  public $kind;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ReturnaddressCustomBatchResponse::class, 'Google_Service_ShoppingContent_ReturnaddressCustomBatchResponse');
