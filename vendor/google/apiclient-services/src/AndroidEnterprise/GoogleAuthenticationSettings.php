<?php


namespace Google\Service\AndroidEnterprise;

class GoogleAuthenticationSettings extends \Google\Model
{
  
  public const DEDICATED_DEVICES_ALLOWED_dedicatedDevicesAllowedUnspecified = 'dedicatedDevicesAllowedUnspecified';
  
  public const DEDICATED_DEVICES_ALLOWED_disallowed = 'disallowed';
  
  public const DEDICATED_DEVICES_ALLOWED_allowed = 'allowed';
  
  public const GOOGLE_AUTHENTICATION_REQUIRED_googleAuthenticationRequiredUnspecified = 'googleAuthenticationRequiredUnspecified';
  
  public const GOOGLE_AUTHENTICATION_REQUIRED_notRequired = 'notRequired';
  
  public const GOOGLE_AUTHENTICATION_REQUIRED_required = 'required';
  
  public $dedicatedDevicesAllowed;
  
  public $googleAuthenticationRequired;

  
  public function setDedicatedDevicesAllowed($dedicatedDevicesAllowed)
  {
    $this->dedicatedDevicesAllowed = $dedicatedDevicesAllowed;
  }
  
  public function getDedicatedDevicesAllowed()
  {
    return $this->dedicatedDevicesAllowed;
  }
  
  public function setGoogleAuthenticationRequired($googleAuthenticationRequired)
  {
    $this->googleAuthenticationRequired = $googleAuthenticationRequired;
  }
  
  public function getGoogleAuthenticationRequired()
  {
    return $this->googleAuthenticationRequired;
  }
}


class_alias(GoogleAuthenticationSettings::class, 'Google_Service_AndroidEnterprise_GoogleAuthenticationSettings');
