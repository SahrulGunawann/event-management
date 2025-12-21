<?php


namespace Google\Service\WorkloadManager;

class RuleExecutionResult extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_SUCCESS = 'STATE_SUCCESS';
  
  public const STATE_STATE_FAILURE = 'STATE_FAILURE';
  
  public const STATE_STATE_SKIPPED = 'STATE_SKIPPED';
  
  public $message;
  
  public $resultCount;
  
  public $rule;
  
  public $scannedResourceCount;
  
  public $state;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setResultCount($resultCount)
  {
    $this->resultCount = $resultCount;
  }
  
  public function getResultCount()
  {
    return $this->resultCount;
  }
  
  public function setRule($rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
  
  public function setScannedResourceCount($scannedResourceCount)
  {
    $this->scannedResourceCount = $scannedResourceCount;
  }
  
  public function getScannedResourceCount()
  {
    return $this->scannedResourceCount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(RuleExecutionResult::class, 'Google_Service_WorkloadManager_RuleExecutionResult');
