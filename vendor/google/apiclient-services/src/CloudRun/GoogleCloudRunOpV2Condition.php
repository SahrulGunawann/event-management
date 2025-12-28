<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2Condition extends \Google\Model
{
  
  public $domainMappingReason;
  
  public $executionReason;
  
  public $internalReason;
  
  public $lastTransitionTime;
  
  public $message;
  
  public $reason;
  
  public $revisionReason;
  
  public $severity;
  
  public $state;
  
  public $type;

  
  public function setDomainMappingReason($domainMappingReason)
  {
    $this->domainMappingReason = $domainMappingReason;
  }
  
  public function getDomainMappingReason()
  {
    return $this->domainMappingReason;
  }
  
  public function setExecutionReason($executionReason)
  {
    $this->executionReason = $executionReason;
  }
  
  public function getExecutionReason()
  {
    return $this->executionReason;
  }
  
  public function setInternalReason($internalReason)
  {
    $this->internalReason = $internalReason;
  }
  
  public function getInternalReason()
  {
    return $this->internalReason;
  }
  
  public function setLastTransitionTime($lastTransitionTime)
  {
    $this->lastTransitionTime = $lastTransitionTime;
  }
  
  public function getLastTransitionTime()
  {
    return $this->lastTransitionTime;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setRevisionReason($revisionReason)
  {
    $this->revisionReason = $revisionReason;
  }
  
  public function getRevisionReason()
  {
    return $this->revisionReason;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudRunOpV2Condition::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2Condition');
