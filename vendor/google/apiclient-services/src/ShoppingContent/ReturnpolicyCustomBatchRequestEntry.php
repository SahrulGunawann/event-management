<?php


namespace Google\Service\ShoppingContent;

class ReturnpolicyCustomBatchRequestEntry extends \Google\Model
{
  
  public $batchId;
  
  public $merchantId;
  
  public $method;
  protected $returnPolicyType = ReturnPolicy::class;
  protected $returnPolicyDataType = '';
  
  public $returnPolicyId;

  
  public function setBatchId($batchId)
  {
    $this->batchId = $batchId;
  }
  
  public function getBatchId()
  {
    return $this->batchId;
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
  
  public function setReturnPolicy(ReturnPolicy $returnPolicy)
  {
    $this->returnPolicy = $returnPolicy;
  }
  
  public function getReturnPolicy()
  {
    return $this->returnPolicy;
  }
  
  public function setReturnPolicyId($returnPolicyId)
  {
    $this->returnPolicyId = $returnPolicyId;
  }
  
  public function getReturnPolicyId()
  {
    return $this->returnPolicyId;
  }
}


class_alias(ReturnpolicyCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_ReturnpolicyCustomBatchRequestEntry');
