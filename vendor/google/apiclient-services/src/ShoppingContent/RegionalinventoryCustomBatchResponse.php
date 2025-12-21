<?php


namespace Google\Service\ShoppingContent;

class RegionalinventoryCustomBatchResponse extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = RegionalinventoryCustomBatchResponseEntry::class;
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


class_alias(RegionalinventoryCustomBatchResponse::class, 'Google_Service_ShoppingContent_RegionalinventoryCustomBatchResponse');
