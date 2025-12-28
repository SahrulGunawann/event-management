<?php


namespace Google\Service\ShoppingContent;

class ReturnpolicyCustomBatchResponse extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = ReturnpolicyCustomBatchResponseEntry::class;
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


class_alias(ReturnpolicyCustomBatchResponse::class, 'Google_Service_ShoppingContent_ReturnpolicyCustomBatchResponse');
