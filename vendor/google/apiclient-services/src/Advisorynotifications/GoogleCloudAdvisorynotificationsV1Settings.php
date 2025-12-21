<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1Settings extends \Google\Model
{
  
  public $etag;
  
  public $name;
  protected $notificationSettingsType = GoogleCloudAdvisorynotificationsV1NotificationSettings::class;
  protected $notificationSettingsDataType = 'map';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationSettings($notificationSettings)
  {
    $this->notificationSettings = $notificationSettings;
  }
  
  public function getNotificationSettings()
  {
    return $this->notificationSettings;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1Settings::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1Settings');
