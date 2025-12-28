<?php


namespace Google\Service\ShoppingContent;

class ReturnaddressCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = ReturnaddressCustomBatchRequestEntry::class;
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


class_alias(ReturnaddressCustomBatchRequest::class, 'Google_Service_ShoppingContent_ReturnaddressCustomBatchRequest');
