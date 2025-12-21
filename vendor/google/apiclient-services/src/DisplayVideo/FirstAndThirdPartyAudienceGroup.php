<?php


namespace Google\Service\DisplayVideo;

class FirstAndThirdPartyAudienceGroup extends \Google\Collection
{
  protected $collection_key = 'settings';
  protected $settingsType = FirstAndThirdPartyAudienceTargetingSetting::class;
  protected $settingsDataType = 'array';

  
  public function setSettings($settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
}


class_alias(FirstAndThirdPartyAudienceGroup::class, 'Google_Service_DisplayVideo_FirstAndThirdPartyAudienceGroup');
