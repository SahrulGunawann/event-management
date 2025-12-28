<?php


namespace Google\Service\CloudHealthcare;

class ConsentHeaderHandling extends \Google\Model
{
  
  public const PROFILE_SCOPE_PROFILE_UNSPECIFIED = 'SCOPE_PROFILE_UNSPECIFIED';
  
  public const PROFILE_PERMIT_EMPTY_SCOPE = 'PERMIT_EMPTY_SCOPE';
  
  public const PROFILE_REQUIRED_ON_READ = 'REQUIRED_ON_READ';
  
  public $profile;

  
  public function setProfile($profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
}


class_alias(ConsentHeaderHandling::class, 'Google_Service_CloudHealthcare_ConsentHeaderHandling');
