<?php


namespace Google\Service\ShoppingContent;

class ShippingsettingsCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = ShippingsettingsCustomBatchRequestEntry::class;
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


class_alias(ShippingsettingsCustomBatchRequest::class, 'Google_Service_ShoppingContent_ShippingsettingsCustomBatchRequest');
