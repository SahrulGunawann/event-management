<?php


namespace Google\Service\ShoppingContent;

class LocalinventoryCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;

  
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
}


class_alias(LocalinventoryCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_LocalinventoryCustomBatchResponseEntry');
