<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2IntentClassificationConfigExample extends \Google\Model
{
  
  public $classifiedPositive;
  
  public $intentType;
  
  public $query;
  
  public $reason;

  
  public function setClassifiedPositive($classifiedPositive)
  {
    $this->classifiedPositive = $classifiedPositive;
  }
  
  public function getClassifiedPositive()
  {
    return $this->classifiedPositive;
  }
  
  public function setIntentType($intentType)
  {
    $this->intentType = $intentType;
  }
  
  public function getIntentType()
  {
    return $this->intentType;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(GoogleCloudRetailV2IntentClassificationConfigExample::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2IntentClassificationConfigExample');
