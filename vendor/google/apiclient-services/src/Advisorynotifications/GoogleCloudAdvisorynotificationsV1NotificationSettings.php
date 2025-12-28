<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1NotificationSettings extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1NotificationSettings::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1NotificationSettings');
