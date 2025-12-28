<?php


namespace Google\Service\ShoppingContent;

class LiasettingsCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = LiasettingsCustomBatchRequestEntry::class;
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


class_alias(LiasettingsCustomBatchRequest::class, 'Google_Service_ShoppingContent_LiasettingsCustomBatchRequest');
