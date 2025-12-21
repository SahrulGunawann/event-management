<?php


namespace Google\Service\AndroidEnterprise;

class EnrollmentToken extends \Google\Model
{
  
  public const ENROLLMENT_TOKEN_TYPE_enrollmentTokenTypeUnspecified = 'enrollmentTokenTypeUnspecified';
  
  public const ENROLLMENT_TOKEN_TYPE_userlessDevice = 'userlessDevice';
  
  public const ENROLLMENT_TOKEN_TYPE_userDevice = 'userDevice';
  
  public $duration;
  
  public $enrollmentTokenType;
  protected $googleAuthenticationOptionsType = EnrollmentTokenGoogleAuthenticationOptions::class;
  protected $googleAuthenticationOptionsDataType = '';
  
  public $token;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEnrollmentTokenType($enrollmentTokenType)
  {
    $this->enrollmentTokenType = $enrollmentTokenType;
  }
  
  public function getEnrollmentTokenType()
  {
    return $this->enrollmentTokenType;
  }
  
  public function setGoogleAuthenticationOptions(EnrollmentTokenGoogleAuthenticationOptions $googleAuthenticationOptions)
  {
    $this->googleAuthenticationOptions = $googleAuthenticationOptions;
  }
  
  public function getGoogleAuthenticationOptions()
  {
    return $this->googleAuthenticationOptions;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(EnrollmentToken::class, 'Google_Service_AndroidEnterprise_EnrollmentToken');
