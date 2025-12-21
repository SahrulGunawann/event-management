<?php


namespace Google\Service\DisplayVideo;

class CustomBiddingModelDetails extends \Google\Model
{
  
  public const READINESS_STATE_READINESS_STATE_UNSPECIFIED = 'READINESS_STATE_UNSPECIFIED';
  
  public const READINESS_STATE_READINESS_STATE_ACTIVE = 'READINESS_STATE_ACTIVE';
  
  public const READINESS_STATE_READINESS_STATE_INSUFFICIENT_DATA = 'READINESS_STATE_INSUFFICIENT_DATA';
  
  public const READINESS_STATE_READINESS_STATE_TRAINING = 'READINESS_STATE_TRAINING';
  
  public const READINESS_STATE_READINESS_STATE_NO_VALID_SCRIPT = 'READINESS_STATE_NO_VALID_SCRIPT';
  
  public const READINESS_STATE_READINESS_STATE_EVALUATION_FAILURE = 'READINESS_STATE_EVALUATION_FAILURE';
  
  public const SUSPENSION_STATE_SUSPENSION_STATE_UNSPECIFIED = 'SUSPENSION_STATE_UNSPECIFIED';
  
  public const SUSPENSION_STATE_SUSPENSION_STATE_ENABLED = 'SUSPENSION_STATE_ENABLED';
  
  public const SUSPENSION_STATE_SUSPENSION_STATE_DORMANT = 'SUSPENSION_STATE_DORMANT';
  
  public const SUSPENSION_STATE_SUSPENSION_STATE_SUSPENDED = 'SUSPENSION_STATE_SUSPENDED';
  
  public $advertiserId;
  
  public $readinessState;
  
  public $suspensionState;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setReadinessState($readinessState)
  {
    $this->readinessState = $readinessState;
  }
  
  public function getReadinessState()
  {
    return $this->readinessState;
  }
  
  public function setSuspensionState($suspensionState)
  {
    $this->suspensionState = $suspensionState;
  }
  
  public function getSuspensionState()
  {
    return $this->suspensionState;
  }
}


class_alias(CustomBiddingModelDetails::class, 'Google_Service_DisplayVideo_CustomBiddingModelDetails');
