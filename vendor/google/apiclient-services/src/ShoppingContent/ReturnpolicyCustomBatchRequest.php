<?php


namespace Google\Service\ShoppingContent;

class ReturnpolicyCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = ReturnpolicyCustomBatchRequestEntry::class;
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


class_alias(ReturnpolicyCustomBatchRequest::class, 'Google_Service_ShoppingContent_ReturnpolicyCustomBatchRequest');
