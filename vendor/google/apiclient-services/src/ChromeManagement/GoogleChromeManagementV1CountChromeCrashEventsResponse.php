<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeCrashEventsResponse extends \Google\Collection
{
  protected $collection_key = 'crashEventCounts';
  protected $crashEventCountsType = GoogleChromeManagementV1CountChromeCrashEventsResponseCrashEventCount::class;
  protected $crashEventCountsDataType = 'array';

  
  public function setCrashEventCounts($crashEventCounts)
  {
    $this->crashEventCounts = $crashEventCounts;
  }
  
  public function getCrashEventCounts()
  {
    return $this->crashEventCounts;
  }
}


class_alias(GoogleChromeManagementV1CountChromeCrashEventsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeCrashEventsResponse');
