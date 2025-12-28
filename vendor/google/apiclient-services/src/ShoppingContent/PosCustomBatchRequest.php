<?php


namespace Google\Service\ShoppingContent;

class PosCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = PosCustomBatchRequestEntry::class;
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


class_alias(PosCustomBatchRequest::class, 'Google_Service_ShoppingContent_PosCustomBatchRequest');
