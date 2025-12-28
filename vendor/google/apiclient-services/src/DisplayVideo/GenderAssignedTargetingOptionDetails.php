<?php


namespace Google\Service\DisplayVideo;

class GenderAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const GENDER_GENDER_UNSPECIFIED = 'GENDER_UNSPECIFIED';
  
  public const GENDER_GENDER_MALE = 'GENDER_MALE';
  
  public const GENDER_GENDER_FEMALE = 'GENDER_FEMALE';
  
  public const GENDER_GENDER_UNKNOWN = 'GENDER_UNKNOWN';
  
  public $gender;

  
  public function setGender($gender)
  {
    $this->gender = $gender;
  }
  
  public function getGender()
  {
    return $this->gender;
  }
}


class_alias(GenderAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_GenderAssignedTargetingOptionDetails');
