<?php


namespace Google\Service\CloudHealthcare;

class Hl7V2StoreMetric extends \Google\Model
{
  
  public $count;
  
  public $messageType;
  
  public $structuredStorageSizeBytes;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
  
  public function setStructuredStorageSizeBytes($structuredStorageSizeBytes)
  {
    $this->structuredStorageSizeBytes = $structuredStorageSizeBytes;
  }
  
  public function getStructuredStorageSizeBytes()
  {
    return $this->structuredStorageSizeBytes;
  }
}


class_alias(Hl7V2StoreMetric::class, 'Google_Service_CloudHealthcare_Hl7V2StoreMetric');
