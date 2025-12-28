<?php


namespace Google\Service\Networkconnectivity;

class SpokeStateReasonCount extends \Google\Model
{
  
  public const STATE_REASON_CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const STATE_REASON_CODE_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const STATE_REASON_CODE_REJECTED = 'REJECTED';
  
  public const STATE_REASON_CODE_PAUSED = 'PAUSED';
  
  public const STATE_REASON_CODE_FAILED = 'FAILED';
  
  public const STATE_REASON_CODE_UPDATE_PENDING_REVIEW = 'UPDATE_PENDING_REVIEW';
  
  public const STATE_REASON_CODE_UPDATE_REJECTED = 'UPDATE_REJECTED';
  
  public const STATE_REASON_CODE_UPDATE_FAILED = 'UPDATE_FAILED';
  
  public $count;
  
  public $stateReasonCode;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setStateReasonCode($stateReasonCode)
  {
    $this->stateReasonCode = $stateReasonCode;
  }
  
  public function getStateReasonCode()
  {
    return $this->stateReasonCode;
  }
}


class_alias(SpokeStateReasonCount::class, 'Google_Service_Networkconnectivity_SpokeStateReasonCount');
