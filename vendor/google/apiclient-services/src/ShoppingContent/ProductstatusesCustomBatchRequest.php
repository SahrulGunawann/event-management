<?php


namespace Google\Service\ShoppingContent;

class ProductstatusesCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = ProductstatusesCustomBatchRequestEntry::class;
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


class_alias(ProductstatusesCustomBatchRequest::class, 'Google_Service_ShoppingContent_ProductstatusesCustomBatchRequest');
