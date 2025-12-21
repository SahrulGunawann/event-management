<?php


namespace Google\Service\ServiceManagement;

class OperationMetadata extends \Google\Collection
{
  protected $collection_key = 'steps';
  
  public $progressPercentage;
  
  public $resourceNames;
  
  public $startTime;
  protected $stepsType = Step::class;
  protected $stepsDataType = 'array';

  
  public function setProgressPercentage($progressPercentage)
  {
    $this->progressPercentage = $progressPercentage;
  }
  
  public function getProgressPercentage()
  {
    return $this->progressPercentage;
  }
  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
}


class_alias(OperationMetadata::class, 'Google_Service_ServiceManagement_OperationMetadata');
