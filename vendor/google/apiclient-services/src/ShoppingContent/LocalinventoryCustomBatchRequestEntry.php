<?php


namespace Google\Service\ShoppingContent;

class LocalinventoryCustomBatchRequestEntry extends \Google\Model
{
  
  public $batchId;
  protected $localInventoryType = LocalInventory::class;
  protected $localInventoryDataType = '';
  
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
  
  public function setLocalInventory(LocalInventory $localInventory)
  {
    $this->localInventory = $localInventory;
  }
  
  public function getLocalInventory()
  {
    return $this->localInventory;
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


class_alias(LocalinventoryCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_LocalinventoryCustomBatchRequestEntry');
