<?php


namespace Google\Service\Dataproc;

class StreamingQueryData extends \Google\Model
{
  
  public $endTimestamp;
  
  public $exception;
  
  public $isActive;
  
  public $name;
  
  public $runId;
  
  public $startTimestamp;
  
  public $streamingQueryId;

  
  public function setEndTimestamp($endTimestamp)
  {
    $this->endTimestamp = $endTimestamp;
  }
  
  public function getEndTimestamp()
  {
    return $this->endTimestamp;
  }
  
  public function setException($exception)
  {
    $this->exception = $exception;
  }
  
  public function getException()
  {
    return $this->exception;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRunId($runId)
  {
    $this->runId = $runId;
  }
  
  public function getRunId()
  {
    return $this->runId;
  }
  
  public function setStartTimestamp($startTimestamp)
  {
    $this->startTimestamp = $startTimestamp;
  }
  
  public function getStartTimestamp()
  {
    return $this->startTimestamp;
  }
  
  public function setStreamingQueryId($streamingQueryId)
  {
    $this->streamingQueryId = $streamingQueryId;
  }
  
  public function getStreamingQueryId()
  {
    return $this->streamingQueryId;
  }
}


class_alias(StreamingQueryData::class, 'Google_Service_Dataproc_StreamingQueryData');
