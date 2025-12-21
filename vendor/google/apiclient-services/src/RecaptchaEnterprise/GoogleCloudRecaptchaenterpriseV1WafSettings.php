<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1WafSettings extends \Google\Model
{
  
  public const WAF_FEATURE_WAF_FEATURE_UNSPECIFIED = 'WAF_FEATURE_UNSPECIFIED';
  
  public const WAF_FEATURE_CHALLENGE_PAGE = 'CHALLENGE_PAGE';
  
  public const WAF_FEATURE_SESSION_TOKEN = 'SESSION_TOKEN';
  
  public const WAF_FEATURE_ACTION_TOKEN = 'ACTION_TOKEN';
  
  public const WAF_FEATURE_EXPRESS = 'EXPRESS';
  
  public const WAF_SERVICE_WAF_SERVICE_UNSPECIFIED = 'WAF_SERVICE_UNSPECIFIED';
  
  public const WAF_SERVICE_CA = 'CA';
  
  public const WAF_SERVICE_FASTLY = 'FASTLY';
  
  public const WAF_SERVICE_CLOUDFLARE = 'CLOUDFLARE';
  
  public const WAF_SERVICE_AKAMAI = 'AKAMAI';
  
  public $wafFeature;
  
  public $wafService;

  
  public function setWafFeature($wafFeature)
  {
    $this->wafFeature = $wafFeature;
  }
  
  public function getWafFeature()
  {
    return $this->wafFeature;
  }
  
  public function setWafService($wafService)
  {
    $this->wafService = $wafService;
  }
  
  public function getWafService()
  {
    return $this->wafService;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1WafSettings::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1WafSettings');
