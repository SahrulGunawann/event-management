<?php


namespace Google\Service\PlayIntegrity;

class AccountActivity extends \Google\Model
{
  
  public const ACTIVITY_LEVEL_ACTIVITY_LEVEL_UNSPECIFIED = 'ACTIVITY_LEVEL_UNSPECIFIED';
  
  public const ACTIVITY_LEVEL_UNEVALUATED = 'UNEVALUATED';
  
  public const ACTIVITY_LEVEL_UNUSUAL = 'UNUSUAL';
  
  public const ACTIVITY_LEVEL_UNKNOWN = 'UNKNOWN';
  
  public const ACTIVITY_LEVEL_TYPICAL_BASIC = 'TYPICAL_BASIC';
  
  public const ACTIVITY_LEVEL_TYPICAL_STRONG = 'TYPICAL_STRONG';
  
  public $activityLevel;

  
  public function setActivityLevel($activityLevel)
  {
    $this->activityLevel = $activityLevel;
  }
  
  public function getActivityLevel()
  {
    return $this->activityLevel;
  }
}


class_alias(AccountActivity::class, 'Google_Service_PlayIntegrity_AccountActivity');
