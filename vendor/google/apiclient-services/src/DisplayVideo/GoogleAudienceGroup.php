<?php


namespace Google\Service\DisplayVideo;

class GoogleAudienceGroup extends \Google\Collection
{
  protected $collection_key = 'settings';
  protected $settingsType = GoogleAudienceTargetingSetting::class;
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


class_alias(GoogleAudienceGroup::class, 'Google_Service_DisplayVideo_GoogleAudienceGroup');
