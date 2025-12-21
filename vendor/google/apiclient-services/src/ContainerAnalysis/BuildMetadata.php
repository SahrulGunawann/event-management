<?php


namespace Google\Service\ContainerAnalysis;

class BuildMetadata extends \Google\Model
{
  
  public $finishedOn;
  
  public $invocationId;
  
  public $startedOn;

  
  public function setFinishedOn($finishedOn)
  {
    $this->finishedOn = $finishedOn;
  }
  
  public function getFinishedOn()
  {
    return $this->finishedOn;
  }
  
  public function setInvocationId($invocationId)
  {
    $this->invocationId = $invocationId;
  }
  
  public function getInvocationId()
  {
    return $this->invocationId;
  }
  
  public function setStartedOn($startedOn)
  {
    $this->startedOn = $startedOn;
  }
  
  public function getStartedOn()
  {
    return $this->startedOn;
  }
}


class_alias(BuildMetadata::class, 'Google_Service_ContainerAnalysis_BuildMetadata');
