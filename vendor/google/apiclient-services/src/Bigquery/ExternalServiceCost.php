<?php


namespace Google\Service\Bigquery;

class ExternalServiceCost extends \Google\Model
{
  
  public $billingMethod;
  
  public $bytesBilled;
  
  public $bytesProcessed;
  
  public $externalService;
  
  public $reservedSlotCount;
  
  public $slotMs;

  
  public function setBillingMethod($billingMethod)
  {
    $this->billingMethod = $billingMethod;
  }
  
  public function getBillingMethod()
  {
    return $this->billingMethod;
  }
  
  public function setBytesBilled($bytesBilled)
  {
    $this->bytesBilled = $bytesBilled;
  }
  
  public function getBytesBilled()
  {
    return $this->bytesBilled;
  }
  
  public function setBytesProcessed($bytesProcessed)
  {
    $this->bytesProcessed = $bytesProcessed;
  }
  
  public function getBytesProcessed()
  {
    return $this->bytesProcessed;
  }
  
  public function setExternalService($externalService)
  {
    $this->externalService = $externalService;
  }
  
  public function getExternalService()
  {
    return $this->externalService;
  }
  
  public function setReservedSlotCount($reservedSlotCount)
  {
    $this->reservedSlotCount = $reservedSlotCount;
  }
  
  public function getReservedSlotCount()
  {
    return $this->reservedSlotCount;
  }
  
  public function setSlotMs($slotMs)
  {
    $this->slotMs = $slotMs;
  }
  
  public function getSlotMs()
  {
    return $this->slotMs;
  }
}


class_alias(ExternalServiceCost::class, 'Google_Service_Bigquery_ExternalServiceCost');
