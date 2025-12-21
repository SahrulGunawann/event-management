<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2DataAccessEvent extends \Google\Model
{
  
  public const OPERATION_OPERATION_UNSPECIFIED = 'OPERATION_UNSPECIFIED';
  
  public const OPERATION_READ = 'READ';
  
  public const OPERATION_MOVE = 'MOVE';
  
  public const OPERATION_COPY = 'COPY';
  
  public $eventId;
  
  public $eventTime;
  
  public $operation;
  
  public $principalEmail;

  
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
}


class_alias(GoogleCloudSecuritycenterV2DataAccessEvent::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2DataAccessEvent');
