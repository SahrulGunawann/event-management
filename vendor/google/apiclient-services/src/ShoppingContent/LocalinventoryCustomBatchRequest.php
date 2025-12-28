<?php


namespace Google\Service\ShoppingContent;

class LocalinventoryCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = LocalinventoryCustomBatchRequestEntry::class;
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


class_alias(LocalinventoryCustomBatchRequest::class, 'Google_Service_ShoppingContent_LocalinventoryCustomBatchRequest');
