<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1WebKeySettings extends \Google\Collection
{
  
  public const CHALLENGE_SECURITY_PREFERENCE_CHALLENGE_SECURITY_PREFERENCE_UNSPECIFIED = 'CHALLENGE_SECURITY_PREFERENCE_UNSPECIFIED';
  
  public const CHALLENGE_SECURITY_PREFERENCE_USABILITY = 'USABILITY';
  
  public const CHALLENGE_SECURITY_PREFERENCE_BALANCE = 'BALANCE';
  
  public const CHALLENGE_SECURITY_PREFERENCE_SECURITY = 'SECURITY';
  
  public const INTEGRATION_TYPE_INTEGRATION_TYPE_UNSPECIFIED = 'INTEGRATION_TYPE_UNSPECIFIED';
  
  public const INTEGRATION_TYPE_SCORE = 'SCORE';
  
  public const INTEGRATION_TYPE_CHECKBOX = 'CHECKBOX';
  
  public const INTEGRATION_TYPE_INVISIBLE = 'INVISIBLE';
  
  public const INTEGRATION_TYPE_POLICY_BASED_CHALLENGE = 'POLICY_BASED_CHALLENGE';
  protected $collection_key = 'allowedDomains';
  
  public $allowAllDomains;
  
  public $allowAmpTraffic;
  
  public $allowedDomains;
  
  public $challengeSecurityPreference;
  protected $challengeSettingsType = GoogleCloudRecaptchaenterpriseV1WebKeySettingsChallengeSettings::class;
  protected $challengeSettingsDataType = '';
  
  public $integrationType;

  
  public function setAllowAllDomains($allowAllDomains)
  {
    $this->allowAllDomains = $allowAllDomains;
  }
  
  public function getAllowAllDomains()
  {
    return $this->allowAllDomains;
  }
  
  public function setAllowAmpTraffic($allowAmpTraffic)
  {
    $this->allowAmpTraffic = $allowAmpTraffic;
  }
  
  public function getAllowAmpTraffic()
  {
    return $this->allowAmpTraffic;
  }
  
  public function setAllowedDomains($allowedDomains)
  {
    $this->allowedDomains = $allowedDomains;
  }
  
  public function getAllowedDomains()
  {
    return $this->allowedDomains;
  }
  
  public function setChallengeSecurityPreference($challengeSecurityPreference)
  {
    $this->challengeSecurityPreference = $challengeSecurityPreference;
  }
  
  public function getChallengeSecurityPreference()
  {
    return $this->challengeSecurityPreference;
  }
  
  public function setChallengeSettings(GoogleCloudRecaptchaenterpriseV1WebKeySettingsChallengeSettings $challengeSettings)
  {
    $this->challengeSettings = $challengeSettings;
  }
  
  public function getChallengeSettings()
  {
    return $this->challengeSettings;
  }
  
  public function setIntegrationType($integrationType)
  {
    $this->integrationType = $integrationType;
  }
  
  public function getIntegrationType()
  {
    return $this->integrationType;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1WebKeySettings::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1WebKeySettings');
