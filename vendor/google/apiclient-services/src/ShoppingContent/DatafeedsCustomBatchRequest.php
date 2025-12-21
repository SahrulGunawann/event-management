<?php


namespace Google\Service\ShoppingContent;

class DatafeedsCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = DatafeedsCustomBatchRequestEntry::class;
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


class_alias(DatafeedsCustomBatchRequest::class, 'Google_Service_ShoppingContent_DatafeedsCustomBatchRequest');
