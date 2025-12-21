<?php


namespace Google\Service\ShoppingContent;

class ReturnpolicyCustomBatchResponseEntry extends \Google\Model
{
  
  public $batchId;
  protected $errorsType = Errors::class;
  protected $errorsDataType = '';
  
  public $kind;
  protected $returnPolicyType = ReturnPolicy::class;
  protected $returnPolicyDataType = '';

  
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
  
  public function setReturnPolicy(ReturnPolicy $returnPolicy)
  {
    $this->returnPolicy = $returnPolicy;
  }
  
  public function getReturnPolicy()
  {
    return $this->returnPolicy;
  }
}


class_alias(ReturnpolicyCustomBatchResponseEntry::class, 'Google_Service_ShoppingContent_ReturnpolicyCustomBatchResponseEntry');
