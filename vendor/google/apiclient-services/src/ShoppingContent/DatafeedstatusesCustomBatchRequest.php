<?php


namespace Google\Service\ShoppingContent;

class DatafeedstatusesCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = DatafeedstatusesCustomBatchRequestEntry::class;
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


class_alias(DatafeedstatusesCustomBatchRequest::class, 'Google_Service_ShoppingContent_DatafeedstatusesCustomBatchRequest');
