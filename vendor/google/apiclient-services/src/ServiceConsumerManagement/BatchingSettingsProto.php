<?php


namespace Google\Service\ServiceConsumerManagement;

class BatchingSettingsProto extends \Google\Model
{
  
  public const FLOW_CONTROL_LIMIT_EXCEEDED_BEHAVIOR_UNSET_BEHAVIOR = 'UNSET_BEHAVIOR';
  
  public const FLOW_CONTROL_LIMIT_EXCEEDED_BEHAVIOR_THROW_EXCEPTION = 'THROW_EXCEPTION';
  
  public const FLOW_CONTROL_LIMIT_EXCEEDED_BEHAVIOR_BLOCK = 'BLOCK';
  
  public const FLOW_CONTROL_LIMIT_EXCEEDED_BEHAVIOR_IGNORE = 'IGNORE';
  
  public $delayThreshold;
  
  public $elementCountLimit;
  
  public $elementCountThreshold;
  
  public $flowControlByteLimit;
  
  public $flowControlElementLimit;
  
  public $flowControlLimitExceededBehavior;
  
  public $requestByteLimit;
  
  public $requestByteThreshold;

  
  public function setDelayThreshold($delayThreshold)
  {
    $this->delayThreshold = $delayThreshold;
  }
  
  public function getDelayThreshold()
  {
    return $this->delayThreshold;
  }
  
  public function setElementCountLimit($elementCountLimit)
  {
    $this->elementCountLimit = $elementCountLimit;
  }
  
  public function getElementCountLimit()
  {
    return $this->elementCountLimit;
  }
  
  public function setElementCountThreshold($elementCountThreshold)
  {
    $this->elementCountThreshold = $elementCountThreshold;
  }
  
  public function getElementCountThreshold()
  {
    return $this->elementCountThreshold;
  }
  
  public function setFlowControlByteLimit($flowControlByteLimit)
  {
    $this->flowControlByteLimit = $flowControlByteLimit;
  }
  
  public function getFlowControlByteLimit()
  {
    return $this->flowControlByteLimit;
  }
  
  public function setFlowControlElementLimit($flowControlElementLimit)
  {
    $this->flowControlElementLimit = $flowControlElementLimit;
  }
  
  public function getFlowControlElementLimit()
  {
    return $this->flowControlElementLimit;
  }
  
  public function setFlowControlLimitExceededBehavior($flowControlLimitExceededBehavior)
  {
    $this->flowControlLimitExceededBehavior = $flowControlLimitExceededBehavior;
  }
  
  public function getFlowControlLimitExceededBehavior()
  {
    return $this->flowControlLimitExceededBehavior;
  }
  
  public function setRequestByteLimit($requestByteLimit)
  {
    $this->requestByteLimit = $requestByteLimit;
  }
  
  public function getRequestByteLimit()
  {
    return $this->requestByteLimit;
  }
  
  public function setRequestByteThreshold($requestByteThreshold)
  {
    $this->requestByteThreshold = $requestByteThreshold;
  }
  
  public function getRequestByteThreshold()
  {
    return $this->requestByteThreshold;
  }
}


class_alias(BatchingSettingsProto::class, 'Google_Service_ServiceConsumerManagement_BatchingSettingsProto');
