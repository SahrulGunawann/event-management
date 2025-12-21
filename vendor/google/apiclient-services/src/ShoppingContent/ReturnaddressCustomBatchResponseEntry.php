<?php


namespace Google\Service\ShoppingContent;

class ReturnaddressCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;
  protected $returnAddressType = ReturnAddress::class;
  protected $returnAddressDataType = '';

  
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
  
  public function setReturnAddress(ReturnAddress $returnAddress)
  {
    $this->returnAddress = $returnAddress;
  }
  
  public function getReturnAddress()
  {
    return $this->returnAddress;
  }
}


class_alias(ReturnaddressCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_ReturnaddressCustomBatchResponseEntry');
