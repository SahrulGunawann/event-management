<?php


namespace Google\Service\ShoppingContent;

class PosCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  protected $inventoryType = PosInventory::class;
  protected $inventoryDataType = '';
  
  public $kind;
  protected $saleType = PosSale::class;
  protected $saleDataType = '';
  protected $storeType = PosStore::class;
  protected $storeDataType = '';

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
  }
  
  public function setErrors(Errors $errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setInventory(PosInventory $inventory)
  {
    $this->inventory = $inventory;
  }
  
  public function getInventory()
  {
    return $this->inventory;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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
}


class_alias(PosCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_PosCustomBatchResponseEntry');
