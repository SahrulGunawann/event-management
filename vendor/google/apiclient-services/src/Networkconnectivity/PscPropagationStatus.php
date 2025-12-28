<?php


namespace Google\Service\Networkconnectivity;

class PscPropagationStatus extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_READY = 'READY';
  
  public const CODE_PROPAGATING = 'PROPAGATING';
  
  public const CODE_ERROR_PRODUCER_PROPAGATED_CONNECTION_LIMIT_EXCEEDED = 'ERROR_PRODUCER_PROPAGATED_CONNECTION_LIMIT_EXCEEDED';
  
  public const CODE_ERROR_PRODUCER_NAT_IP_SPACE_EXHAUSTED = 'ERROR_PRODUCER_NAT_IP_SPACE_EXHAUSTED';
  
  public const CODE_ERROR_PRODUCER_QUOTA_EXCEEDED = 'ERROR_PRODUCER_QUOTA_EXCEEDED';
  
  public const CODE_ERROR_CONSUMER_QUOTA_EXCEEDED = 'ERROR_CONSUMER_QUOTA_EXCEEDED';
  
  public $code;
  
  public $message;
  
  public $sourceForwardingRule;
  
  public $sourceGroup;
  
  public $sourceSpoke;
  
  public $targetGroup;
  
  public $targetSpoke;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSourceForwardingRule($sourceForwardingRule)
  {
    $this->sourceForwardingRule = $sourceForwardingRule;
  }
  
  public function getSourceForwardingRule()
  {
    return $this->sourceForwardingRule;
  }
  
  public function setSourceGroup($sourceGroup)
  {
    $this->sourceGroup = $sourceGroup;
  }
  
  public function getSourceGroup()
  {
    return $this->sourceGroup;
  }
  
  public function setSourceSpoke($sourceSpoke)
  {
    $this->sourceSpoke = $sourceSpoke;
  }
  
  public function getSourceSpoke()
  {
    return $this->sourceSpoke;
  }
  
  public function setTargetGroup($targetGroup)
  {
    $this->targetGroup = $targetGroup;
  }
  
  public function getTargetGroup()
  {
    return $this->targetGroup;
  }
  
  public function setTargetSpoke($targetSpoke)
  {
    $this->targetSpoke = $targetSpoke;
  }
  
  public function getTargetSpoke()
  {
    return $this->targetSpoke;
  }
}


class_alias(PscPropagationStatus::class, 'Google_Service_Networkconnectivity_PscPropagationStatus');
