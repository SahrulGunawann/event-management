<?php


namespace Google\Service\ResourceSettings;

class GoogleCloudResourcesettingsV1ListSettingsResponse extends \Google\Collection
{
  protected $collection_key = 'settings';
  
  public $nextPageToken;
  protected $settingsType = GoogleCloudResourcesettingsV1Setting::class;
  protected $settingsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSettings($settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
}


class_alias(GoogleCloudResourcesettingsV1ListSettingsResponse::class, 'Google_Service_ResourceSettings_GoogleCloudResourcesettingsV1ListSettingsResponse');
