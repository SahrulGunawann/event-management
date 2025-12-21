<?php


namespace Google\Service\AndroidManagement;

class GoogleAuthenticationSettings extends \Google\Model
{
  
  public const GOOGLE_AUTHENTICATION_REQUIRED_GOOGLE_AUTHENTICATION_REQUIRED_UNSPECIFIED = 'GOOGLE_AUTHENTICATION_REQUIRED_UNSPECIFIED';
  
  public const GOOGLE_AUTHENTICATION_REQUIRED_NOT_REQUIRED = 'NOT_REQUIRED';
  
  public const GOOGLE_AUTHENTICATION_REQUIRED_REQUIRED = 'REQUIRED';
  
  public $googleAuthenticationRequired;

  
  public function setGoogleAuthenticationRequired($googleAuthenticationRequired)
  {
    $this->googleAuthenticationRequired = $googleAuthenticationRequired;
  }
  
  public function getGoogleAuthenticationRequired()
  {
    return $this->googleAuthenticationRequired;
  }
}


class_alias(GoogleAuthenticationSettings::class, 'Google_Service_AndroidManagement_GoogleAuthenticationSettings');
