<?php


namespace Google\Service\PubsubLite;

class SeekSubscriptionRequest extends \Google\Model
{
  
  public const NAMED_TARGET_NAMED_TARGET_UNSPECIFIED = 'NAMED_TARGET_UNSPECIFIED';
  
  public const NAMED_TARGET_TAIL = 'TAIL';
  
  public const NAMED_TARGET_HEAD = 'HEAD';
  
  public $namedTarget;
  protected $timeTargetType = TimeTarget::class;
  protected $timeTargetDataType = '';

  
  public function setNamedTarget($namedTarget)
  {
    $this->namedTarget = $namedTarget;
  }
  
  public function getNamedTarget()
  {
    return $this->namedTarget;
  }
  
  public function setTimeTarget(TimeTarget $timeTarget)
  {
    $this->timeTarget = $timeTarget;
  }
  
  public function getTimeTarget()
  {
    return $this->timeTarget;
  }
}


class_alias(SeekSubscriptionRequest::class, 'Google_Service_PubsubLite_SeekSubscriptionRequest');
