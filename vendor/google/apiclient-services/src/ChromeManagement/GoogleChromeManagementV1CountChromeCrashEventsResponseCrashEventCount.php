<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountChromeCrashEventsResponseCrashEventCount extends \Google\Model
{
  
  public $browserVersion;
  
  public $count;
  protected $dateType = GoogleTypeDate::class;
  protected $dateDataType = '';

  
  public function setBrowserVersion($browserVersion)
  {
    $this->browserVersion = $browserVersion;
  }
  
  public function getBrowserVersion()
  {
    return $this->browserVersion;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setDate(GoogleTypeDate $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
}


class_alias(GoogleChromeManagementV1CountChromeCrashEventsResponseCrashEventCount::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountChromeCrashEventsResponseCrashEventCount');
