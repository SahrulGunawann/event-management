<?php


namespace Google\Service\DisplayVideo;

class CombinedAudienceGroup extends \Google\Collection
{
  protected $collection_key = 'settings';
  protected $settingsType = CombinedAudienceTargetingSetting::class;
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


class_alias(CombinedAudienceGroup::class, 'Google_Service_DisplayVideo_CombinedAudienceGroup');
