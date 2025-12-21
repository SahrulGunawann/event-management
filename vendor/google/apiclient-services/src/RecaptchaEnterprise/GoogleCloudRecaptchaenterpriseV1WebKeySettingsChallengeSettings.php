<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1WebKeySettingsChallengeSettings extends \Google\Model
{
  protected $actionSettingsType = GoogleCloudRecaptchaenterpriseV1WebKeySettingsActionSettings::class;
  protected $actionSettingsDataType = 'map';
  protected $defaultSettingsType = GoogleCloudRecaptchaenterpriseV1WebKeySettingsActionSettings::class;
  protected $defaultSettingsDataType = '';

  
  public function setActionSettings($actionSettings)
  {
    $this->actionSettings = $actionSettings;
  }
  
  public function getActionSettings()
  {
    return $this->actionSettings;
  }
  
  public function setDefaultSettings(GoogleCloudRecaptchaenterpriseV1WebKeySettingsActionSettings $defaultSettings)
  {
    $this->defaultSettings = $defaultSettings;
  }
  
  public function getDefaultSettings()
  {
    return $this->defaultSettings;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1WebKeySettingsChallengeSettings::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1WebKeySettingsChallengeSettings');
