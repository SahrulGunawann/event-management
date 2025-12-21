<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1WebKeySettingsActionSettings extends \Google\Model
{
  
  public $scoreThreshold;

  
  public function setScoreThreshold($scoreThreshold)
  {
    $this->scoreThreshold = $scoreThreshold;
  }
  
  public function getScoreThreshold()
  {
    return $this->scoreThreshold;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1WebKeySettingsActionSettings::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1WebKeySettingsActionSettings');
