<?php


namespace Google\Service\ShoppingContent;

class ProductstatusesCustomBatchRequestEntry extends \Google\Collection
{
  protected $collection_key = 'destinations';
  
  public $batchId;
  
  public $destinations;
  
  public $includeAttributes;
  
  public $merchantId;
  
  public $method;
  
  public $productId;

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setIncludeAttributes($includeAttributes)
  {
    $this->includeAttributes = $includeAttributes;
  }
  
  public function getIncludeAttributes()
  {
    return $this->includeAttributes;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(ProductstatusesCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_ProductstatusesCustomBatchRequestEntry');
