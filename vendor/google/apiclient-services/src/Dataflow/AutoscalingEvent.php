<?php


namespace Google\Service\Dataflow;

class AutoscalingEvent extends \Google\Model
{
  
  public const EVENT_TYPE_TYPE_UNKNOWN = 'TYPE_UNKNOWN';
  
  public const EVENT_TYPE_TARGET_NUM_WORKERS_CHANGED = 'TARGET_NUM_WORKERS_CHANGED';
  
  public const EVENT_TYPE_CURRENT_NUM_WORKERS_CHANGED = 'CURRENT_NUM_WORKERS_CHANGED';
  
  public const EVENT_TYPE_ACTUATION_FAILURE = 'ACTUATION_FAILURE';
  
  public const EVENT_TYPE_NO_CHANGE = 'NO_CHANGE';
  
  public $currentNumWorkers;
  protected $descriptionType = StructuredMessage::class;
  protected $descriptionDataType = '';
  
  public $eventType;
  
  public $targetNumWorkers;
  
  public $time;
  
  public $workerPool;

  
  public function setCurrentNumWorkers($currentNumWorkers)
  {
    $this->currentNumWorkers = $currentNumWorkers;
  }
  
  public function getCurrentNumWorkers()
  {
    return $this->currentNumWorkers;
  }
  
  public function setDescription(StructuredMessage $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setTargetNumWorkers($targetNumWorkers)
  {
    $this->targetNumWorkers = $targetNumWorkers;
  }
  
  public function getTargetNumWorkers()
  {
    return $this->targetNumWorkers;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(AutoscalingEvent::class, 'Google_Service_Dataflow_AutoscalingEvent');
