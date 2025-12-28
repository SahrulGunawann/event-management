<?php


namespace Google\Service\AndroidManagement;

class SigninDetail extends \Google\Model
{
  
  public const ALLOW_PERSONAL_USAGE_ALLOW_PERSONAL_USAGE_UNSPECIFIED = 'ALLOW_PERSONAL_USAGE_UNSPECIFIED';
  
  public const ALLOW_PERSONAL_USAGE_PERSONAL_USAGE_ALLOWED = 'PERSONAL_USAGE_ALLOWED';
  
  public const ALLOW_PERSONAL_USAGE_PERSONAL_USAGE_DISALLOWED = 'PERSONAL_USAGE_DISALLOWED';
  
  public const ALLOW_PERSONAL_USAGE_PERSONAL_USAGE_DISALLOWED_USERLESS = 'PERSONAL_USAGE_DISALLOWED_USERLESS';
  
  public const DEFAULT_STATUS_SIGNIN_DETAIL_DEFAULT_STATUS_UNSPECIFIED = 'SIGNIN_DETAIL_DEFAULT_STATUS_UNSPECIFIED';
  
  public const DEFAULT_STATUS_SIGNIN_DETAIL_IS_DEFAULT = 'SIGNIN_DETAIL_IS_DEFAULT';
  
  public const DEFAULT_STATUS_SIGNIN_DETAIL_IS_NOT_DEFAULT = 'SIGNIN_DETAIL_IS_NOT_DEFAULT';
  
  public $allowPersonalUsage;
  
  public $defaultStatus;
  
  public $qrCode;
  
  public $signinEnrollmentToken;
  
  public $signinUrl;
  
  public $tokenTag;

  
  public function setAllowPersonalUsage($allowPersonalUsage)
  {
    $this->allowPersonalUsage = $allowPersonalUsage;
  }
  
  public function getAllowPersonalUsage()
  {
    return $this->allowPersonalUsage;
  }
  
  public function setDefaultStatus($defaultStatus)
  {
    $this->defaultStatus = $defaultStatus;
  }
  
  public function getDefaultStatus()
  {
    return $this->defaultStatus;
  }
  
  public function setQrCode($qrCode)
  {
    $this->qrCode = $qrCode;
  }
  
  public function getQrCode()
  {
    return $this->qrCode;
  }
  
  public function setSigninEnrollmentToken($signinEnrollmentToken)
  {
    $this->signinEnrollmentToken = $signinEnrollmentToken;
  }
  
  public function getSigninEnrollmentToken()
  {
    return $this->signinEnrollmentToken;
  }
  
  public function setSigninUrl($signinUrl)
  {
    $this->signinUrl = $signinUrl;
  }
  
  public function getSigninUrl()
  {
    return $this->signinUrl;
  }
  
  public function setTokenTag($tokenTag)
  {
    $this->tokenTag = $tokenTag;
  }
  
  public function getTokenTag()
  {
    return $this->tokenTag;
  }
}


class_alias(SigninDetail::class, 'Google_Service_AndroidManagement_SigninDetail');
