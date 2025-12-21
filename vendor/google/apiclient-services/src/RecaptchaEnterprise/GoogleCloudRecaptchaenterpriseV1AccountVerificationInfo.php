<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1AccountVerificationInfo extends \Google\Collection
{
  
  public const LATEST_VERIFICATION_RESULT_RESULT_UNSPECIFIED = 'RESULT_UNSPECIFIED';
  
  public const LATEST_VERIFICATION_RESULT_SUCCESS_USER_VERIFIED = 'SUCCESS_USER_VERIFIED';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_USER_NOT_VERIFIED = 'ERROR_USER_NOT_VERIFIED';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_SITE_ONBOARDING_INCOMPLETE = 'ERROR_SITE_ONBOARDING_INCOMPLETE';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_RECIPIENT_NOT_ALLOWED = 'ERROR_RECIPIENT_NOT_ALLOWED';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_RECIPIENT_ABUSE_LIMIT_EXHAUSTED = 'ERROR_RECIPIENT_ABUSE_LIMIT_EXHAUSTED';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_CRITICAL_INTERNAL = 'ERROR_CRITICAL_INTERNAL';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_CUSTOMER_QUOTA_EXHAUSTED = 'ERROR_CUSTOMER_QUOTA_EXHAUSTED';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_VERIFICATION_BYPASSED = 'ERROR_VERIFICATION_BYPASSED';
  
  public const LATEST_VERIFICATION_RESULT_ERROR_VERDICT_MISMATCH = 'ERROR_VERDICT_MISMATCH';
  protected $collection_key = 'endpoints';
  protected $endpointsType = GoogleCloudRecaptchaenterpriseV1EndpointVerificationInfo::class;
  protected $endpointsDataType = 'array';
  
  public $languageCode;
  
  public $latestVerificationResult;
  
  public $username;

  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLatestVerificationResult($latestVerificationResult)
  {
    $this->latestVerificationResult = $latestVerificationResult;
  }
  
  public function getLatestVerificationResult()
  {
    return $this->latestVerificationResult;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1AccountVerificationInfo::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1AccountVerificationInfo');
