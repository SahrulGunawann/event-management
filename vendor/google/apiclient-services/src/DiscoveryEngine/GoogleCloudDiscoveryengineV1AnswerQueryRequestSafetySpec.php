<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestSafetySpec extends \Google\Collection
{
  protected $collection_key = 'safetySettings';
  
  public $enable;
  protected $safetySettingsType = GoogleCloudDiscoveryengineV1AnswerQueryRequestSafetySpecSafetySetting::class;
  protected $safetySettingsDataType = 'array';

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
  
  public function setSafetySettings($safetySettings)
  {
    $this->safetySettings = $safetySettings;
  }
  
  public function getSafetySettings()
  {
    return $this->safetySettings;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestSafetySpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestSafetySpec');
