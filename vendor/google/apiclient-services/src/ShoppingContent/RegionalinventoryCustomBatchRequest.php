<?php


namespace Google\Service\ShoppingContent;

class RegionalinventoryCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = RegionalinventoryCustomBatchRequestEntry::class;
  protected $entriesDataType = 'array';

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(RegionalinventoryCustomBatchRequest::class, 'Google_Service_ShoppingContent_RegionalinventoryCustomBatchRequest');
