<?php


namespace Google\Service\Genomics;

class CheckInRequest extends \Google\Collection
{
  protected $collection_key = 'events';
  protected $deadlineExpiredType = GenomicsEmpty::class;
  protected $deadlineExpiredDataType = '';
  
  public $event;
  protected $eventsType = TimestampedEvent::class;
  protected $eventsDataType = 'array';
  protected $resultType = Status::class;
  protected $resultDataType = '';
  
  public $sosReport;
  protected $workerStatusType = WorkerStatus::class;
  protected $workerStatusDataType = '';

  
  public function setDeadlineExpired(GenomicsEmpty $deadlineExpired)
  {
    $this->deadlineExpired = $deadlineExpired;
  }
  
  public function getDeadlineExpired()
  {
    return $this->deadlineExpired;
  }
  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setEvents($events)
  {
    $this->events = $events;
  }
  
  public function getEvents()
  {
    return $this->events;
  }
  
  public function setResult(Status $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setSosReport($sosReport)
  {
    $this->sosReport = $sosReport;
  }
  
  public function getSosReport()
  {
    return $this->sosReport;
  }
  
  public function setWorkerStatus(WorkerStatus $workerStatus)
  {
    $this->workerStatus = $workerStatus;
  }
  
  public function getWorkerStatus()
  {
    return $this->workerStatus;
  }
}


class_alias(CheckInRequest::class, 'Google_Service_Genomics_CheckInRequest');
