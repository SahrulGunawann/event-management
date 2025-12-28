<?php


namespace Google\Service\DisplayVideo;

class ParentalStatusAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const PARENTAL_STATUS_PARENTAL_STATUS_UNSPECIFIED = 'PARENTAL_STATUS_UNSPECIFIED';
  
  public const PARENTAL_STATUS_PARENTAL_STATUS_PARENT = 'PARENTAL_STATUS_PARENT';
  
  public const PARENTAL_STATUS_PARENTAL_STATUS_NOT_A_PARENT = 'PARENTAL_STATUS_NOT_A_PARENT';
  
  public const PARENTAL_STATUS_PARENTAL_STATUS_UNKNOWN = 'PARENTAL_STATUS_UNKNOWN';
  
  public $parentalStatus;

  
  public function setParentalStatus($parentalStatus)
  {
    $this->parentalStatus = $parentalStatus;
  }
  
  public function getParentalStatus()
  {
    return $this->parentalStatus;
  }
}


class_alias(ParentalStatusAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ParentalStatusAssignedTargetingOptionDetails');
