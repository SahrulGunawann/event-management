<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaDataRetentionSettings extends \Google\Model
{
  
  public const EVENT_DATA_RETENTION_RETENTION_DURATION_UNSPECIFIED = 'RETENTION_DURATION_UNSPECIFIED';
  
  public const EVENT_DATA_RETENTION_TWO_MONTHS = 'TWO_MONTHS';
  
  public const EVENT_DATA_RETENTION_FOURTEEN_MONTHS = 'FOURTEEN_MONTHS';
  
  public const EVENT_DATA_RETENTION_TWENTY_SIX_MONTHS = 'TWENTY_SIX_MONTHS';
  
  public const EVENT_DATA_RETENTION_THIRTY_EIGHT_MONTHS = 'THIRTY_EIGHT_MONTHS';
  
  public const EVENT_DATA_RETENTION_FIFTY_MONTHS = 'FIFTY_MONTHS';
  
  public const USER_DATA_RETENTION_RETENTION_DURATION_UNSPECIFIED = 'RETENTION_DURATION_UNSPECIFIED';
  
  public const USER_DATA_RETENTION_TWO_MONTHS = 'TWO_MONTHS';
  
  public const USER_DATA_RETENTION_FOURTEEN_MONTHS = 'FOURTEEN_MONTHS';
  
  public const USER_DATA_RETENTION_TWENTY_SIX_MONTHS = 'TWENTY_SIX_MONTHS';
  
  public const USER_DATA_RETENTION_THIRTY_EIGHT_MONTHS = 'THIRTY_EIGHT_MONTHS';
  
  public const USER_DATA_RETENTION_FIFTY_MONTHS = 'FIFTY_MONTHS';
  
  public $eventDataRetention;
  
  public $name;
  
  public $resetUserDataOnNewActivity;
  
  public $userDataRetention;

  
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
  
  public function setUserDataRetention($userDataRetention)
  {
    $this->userDataRetention = $userDataRetention;
  }
  
  public function getUserDataRetention()
  {
    return $this->userDataRetention;
  }
}


class_alias(GoogleAnalyticsAdminV1betaDataRetentionSettings::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaDataRetentionSettings');
