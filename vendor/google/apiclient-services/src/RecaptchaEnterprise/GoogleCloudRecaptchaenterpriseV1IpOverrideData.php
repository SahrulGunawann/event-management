<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1IpOverrideData extends \Google\Model
{
  
  public const OVERRIDE_TYPE_OVERRIDE_TYPE_UNSPECIFIED = 'OVERRIDE_TYPE_UNSPECIFIED';
  
  public const OVERRIDE_TYPE_ALLOW = 'ALLOW';
  
  public $ip;
  
  public $overrideType;

  
  public function setIp($ip)
  {
    $this->ip = $ip;
  }
  
  public function getIp()
  {
    return $this->ip;
  }
  
  public function setOverrideType($overrideType)
  {
    $this->overrideType = $overrideType;
  }
  
  public function getOverrideType()
  {
    return $this->overrideType;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1IpOverrideData::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1IpOverrideData');
