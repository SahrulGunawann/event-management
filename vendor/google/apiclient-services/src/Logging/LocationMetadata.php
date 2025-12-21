<?php


namespace Google\Service\Logging;

class LocationMetadata extends \Google\Model
{
  
  public $logAnalyticsEnabled;

  
  public function setLogAnalyticsEnabled($logAnalyticsEnabled)
  {
    $this->logAnalyticsEnabled = $logAnalyticsEnabled;
  }
  
  public function getLogAnalyticsEnabled()
  {
    return $this->logAnalyticsEnabled;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_Logging_LocationMetadata');
