<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2DataFlowEvent extends \Google\Model
{
  
  public const OPERATION_OPERATION_UNSPECIFIED = 'OPERATION_UNSPECIFIED';
  
  public const OPERATION_READ = 'READ';
  
  public const OPERATION_MOVE = 'MOVE';
  
  public const OPERATION_COPY = 'COPY';
  
  public $eventId;
  
  public $eventTime;
  
  public $operation;
  
  public $principalEmail;
  
  public $violatedLocation;

  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setPrincipalEmail($principalEmail)
  {
    $this->principalEmail = $principalEmail;
  }
  
  public function getPrincipalEmail()
  {
    return $this->principalEmail;
  }
  
  public function setViolatedLocation($violatedLocation)
  {
    $this->violatedLocation = $violatedLocation;
  }
  
  public function getViolatedLocation()
  {
    return $this->violatedLocation;
  }
}


class_alias(GoogleCloudSecuritycenterV2DataFlowEvent::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2DataFlowEvent');
