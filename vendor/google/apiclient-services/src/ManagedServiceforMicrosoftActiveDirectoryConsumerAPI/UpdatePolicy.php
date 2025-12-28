<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class UpdatePolicy extends \Google\Collection
{
  
  public const CHANNEL_UPDATE_CHANNEL_UNSPECIFIED = 'UPDATE_CHANNEL_UNSPECIFIED';
  
  public const CHANNEL_EARLIER = 'EARLIER';
  
  public const CHANNEL_LATER = 'LATER';
  
  public const CHANNEL_WEEK1 = 'WEEK1';
  
  public const CHANNEL_WEEK2 = 'WEEK2';
  
  public const CHANNEL_WEEK5 = 'WEEK5';
  protected $collection_key = 'denyMaintenancePeriods';
  
  public $channel;
  protected $denyMaintenancePeriodsType = DenyMaintenancePeriod::class;
  protected $denyMaintenancePeriodsDataType = 'array';
  protected $windowType = MaintenanceWindow::class;
  protected $windowDataType = '';

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setDenyMaintenancePeriods($denyMaintenancePeriods)
  {
    $this->denyMaintenancePeriods = $denyMaintenancePeriods;
  }
  
  public function getDenyMaintenancePeriods()
  {
    return $this->denyMaintenancePeriods;
  }
  
  public function setWindow(MaintenanceWindow $window)
  {
    $this->window = $window;
  }
  
  public function getWindow()
  {
    return $this->window;
  }
}


class_alias(UpdatePolicy::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_UpdatePolicy');
