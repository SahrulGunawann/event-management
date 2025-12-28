<?php


namespace Google\Service\DisplayVideo;

class FirstPartyAndPartnerAudienceGroup extends \Google\Collection
{
  protected $collection_key = 'settings';
  protected $settingsType = FirstPartyAndPartnerAudienceTargetingSetting::class;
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


class_alias(FirstPartyAndPartnerAudienceGroup::class, 'Google_Service_DisplayVideo_FirstPartyAndPartnerAudienceGroup');
