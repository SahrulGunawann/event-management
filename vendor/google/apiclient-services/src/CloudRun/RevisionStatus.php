<?php


namespace Google\Service\CloudRun;

class RevisionStatus extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = GoogleCloudRunV1Condition::class;
  protected $conditionsDataType = 'array';
  
  public $imageDigest;
  
  public $logUrl;
  
  public $observedGeneration;
  
  public $serviceName;

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setImageDigest($imageDigest)
  {
    $this->imageDigest = $imageDigest;
  }
  
  public function getImageDigest()
  {
    return $this->imageDigest;
  }
  
  public function setLogUrl($logUrl)
  {
    $this->logUrl = $logUrl;
  }
  
  public function getLogUrl()
  {
    return $this->logUrl;
  }
  
  public function setObservedGeneration($observedGeneration)
  {
    $this->observedGeneration = $observedGeneration;
  }
  
  public function getObservedGeneration()
  {
    return $this->observedGeneration;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(RevisionStatus::class, 'Google_Service_CloudRun_RevisionStatus');
