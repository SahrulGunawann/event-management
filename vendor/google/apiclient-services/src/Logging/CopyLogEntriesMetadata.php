<?php


namespace Google\Service\Logging;

class CopyLogEntriesMetadata extends \Google\Model
{
  
  public const STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const STATE_OPERATION_STATE_SCHEDULED = 'OPERATION_STATE_SCHEDULED';
  
  public const STATE_OPERATION_STATE_WAITING_FOR_PERMISSIONS = 'OPERATION_STATE_WAITING_FOR_PERMISSIONS';
  
  public const STATE_OPERATION_STATE_RUNNING = 'OPERATION_STATE_RUNNING';
  
  public const STATE_OPERATION_STATE_SUCCEEDED = 'OPERATION_STATE_SUCCEEDED';
  
  public const STATE_OPERATION_STATE_FAILED = 'OPERATION_STATE_FAILED';
  
  public const STATE_OPERATION_STATE_CANCELLED = 'OPERATION_STATE_CANCELLED';
  
  public const STATE_OPERATION_STATE_PENDING = 'OPERATION_STATE_PENDING';
  
  public $cancellationRequested;
  
  public $destination;
  
  public $endTime;
  
  public $progress;
  protected $requestType = CopyLogEntriesRequest::class;
  protected $requestDataType = '';
  
  public $source;
  
  public $startTime;
  
  public $state;
  
  public $verb;
  
  public $writerIdentity;

  
  public function setCancellationRequested($cancellationRequested)
  {
    $this->cancellationRequested = $cancellationRequested;
  }
  
  public function getCancellationRequested()
  {
    return $this->cancellationRequested;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setProgress($progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setRequest(CopyLogEntriesRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  
  public function getVerb()
  {
    return $this->verb;
  }
  
  public function setWriterIdentity($writerIdentity)
  {
    $this->writerIdentity = $writerIdentity;
  }
  
  public function getWriterIdentity()
  {
    return $this->writerIdentity;
  }
}


class_alias(CopyLogEntriesMetadata::class, 'Google_Service_Logging_CopyLogEntriesMetadata');
