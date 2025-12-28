<?php


namespace Google\Service\CloudTalentSolution;

class ClientEvent extends \Google\Model
{
  
  public $createTime;
  
  public $eventId;
  
  public $eventNotes;
  protected $jobEventType = JobEvent::class;
  protected $jobEventDataType = '';
  
  public $requestId;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setEventNotes($eventNotes)
  {
    $this->eventNotes = $eventNotes;
  }
  
  public function getEventNotes()
  {
    return $this->eventNotes;
  }
  
  public function setJobEvent(JobEvent $jobEvent)
  {
    $this->jobEvent = $jobEvent;
  }
  
  public function getJobEvent()
  {
    return $this->jobEvent;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(ClientEvent::class, 'Google_Service_CloudTalentSolution_ClientEvent');
