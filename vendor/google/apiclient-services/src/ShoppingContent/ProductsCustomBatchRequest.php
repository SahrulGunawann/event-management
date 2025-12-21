<?php


namespace Google\Service\ShoppingContent;

class ProductsCustomBatchRequest extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = ProductsCustomBatchRequestEntry::class;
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


class_alias(ProductsCustomBatchRequest::class, 'Google_Service_ShoppingContent_ProductsCustomBatchRequest');
