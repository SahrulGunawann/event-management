<?php


namespace Google\Service\ShoppingContent;

class RegionalinventoryCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;
  protected $regionalInventoryType = RegionalInventory::class;
  protected $regionalInventoryDataType = '';

  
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRegionalInventory(RegionalInventory $regionalInventory)
  {
    $this->regionalInventory = $regionalInventory;
  }
  
  public function getRegionalInventory()
  {
    return $this->regionalInventory;
  }
}


class_alias(RegionalinventoryCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_RegionalinventoryCustomBatchResponseEntry');
