<?php


namespace Google\Service\DisplayVideo;

class CustomListGroup extends \Google\Collection
{
  protected $collection_key = 'settings';
  protected $settingsType = CustomListTargetingSetting::class;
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


class_alias(CustomListGroup::class, 'Google_Service_DisplayVideo_CustomListGroup');
