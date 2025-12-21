<?php


namespace Google\Service\ShoppingContent;

class ReturnaddressCustomBatchRequestEntry extends \Google\Model
{
  
  public $batchId;
  
  public $merchantId;
  
  public $method;
  protected $returnAddressType = ReturnAddress::class;
  protected $returnAddressDataType = '';
  
  public $returnAddressId;

  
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
  
  public function setReturnAddress(ReturnAddress $returnAddress)
  {
    $this->returnAddress = $returnAddress;
  }
  
  public function getReturnAddress()
  {
    return $this->returnAddress;
  }
  
  public function setReturnAddressId($returnAddressId)
  {
    $this->returnAddressId = $returnAddressId;
  }
  
  public function getReturnAddressId()
  {
    return $this->returnAddressId;
  }
}


class_alias(ReturnaddressCustomBatchRequestEntry::class, 'Google_Service_ShoppingContent_ReturnaddressCustomBatchRequestEntry');
