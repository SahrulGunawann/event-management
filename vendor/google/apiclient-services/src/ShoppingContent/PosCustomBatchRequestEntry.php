<?php


namespace Google\Service\ShoppingContent;

class PosCustomBatchRequestEntry extends \Google\Model
{
  
  public $batchId;
  protected $inventoryType = PosInventory::class;
  protected $inventoryDataType = '';
  
  public $merchantId;
  
  public $method;
  protected $saleType = PosSale::class;
  protected $saleDataType = '';
  protected $storeType = PosStore::class;
  protected $storeDataType = '';
  
  public $storeCode;
  
  public $targetMerchantId;

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setInventory(PosInventory $inventory)
  {
    $this->inventory = $inventory;
  }
  
  public function getInventory()
  {
    return $this->inventory;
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
  
  public function setSale(PosSale $sale)
  {
    $this->sale = $sale;
  }
  
  public function getSale()
  {
    return $this->sale;
  }
  
  public function setStore(PosStore $store)
  {
    $this->store = $store;
  }
  
  public function getStore()
  {
    return $this->store;
  }
  
  public function setStoreCode($storeCode)
  {
    $this->storeCode = $storeCode;
  }
  
  public function getStoreCode()
  {
    return $this->storeCode;
  }
  
  public function setTargetMerchantId($targetMerchantId)
  {
    $this->targetMerchantId = $targetMerchantId;
  }
  
  public function getTargetMerchantId()
  {
    return $this->targetMerchantId;
  }
}


class_alias(PosCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_PosCustomBatchRequestEntry');
