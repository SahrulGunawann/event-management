<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeveloperSubscription extends \Google\Model
{
  
  public $apiproduct;
  
  public $createdAt;
  
  public $endTime;
  
  public $lastModifiedAt;
  
  public $name;
  
  public $startTime;

  
  public function setApiproduct($apiproduct)
  {
    $this->apiproduct = $apiproduct;
  }
  
  public function getApiproduct()
  {
    return $this->apiproduct;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudApigeeV1DeveloperSubscription::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeveloperSubscription');
