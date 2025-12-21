<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaDataRetentionSettings extends \Google\Model
{
  
  public $eventDataRetention;
  
  public $name;
  
  public $resetUserDataOnNewActivity;

  
  public function setEventDataRetention($eventDataRetention)
  {
    $this->eventDataRetention = $eventDataRetention;
  }
  
  public function getEventDataRetention()
  {
    return $this->eventDataRetention;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResetUserDataOnNewActivity($resetUserDataOnNewActivity)
  {
    $this->resetUserDataOnNewActivity = $resetUserDataOnNewActivity;
  }
  
  public function getResetUserDataOnNewActivity()
  {
    return $this->resetUserDataOnNewActivity;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaDataRetentionSettings::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaDataRetentionSettings');
