<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_QUEUED = 'QUEUED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_CANCELING = 'CANCELING';
  
  public const STATE_CANCELED = 'CANCELED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED_WITH_ERRORS = 'SUCCEEDED_WITH_ERRORS';
  
  public $completionPercent;
  
  public $message;
  
  public $state;
  
  public $updateTime;

  
  public function setCompletionPercent($completionPercent)
  {
    $this->completionPercent = $completionPercent;
  }
  
  public function getCompletionPercent()
  {
    return $this->completionPercent;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobStatus');
