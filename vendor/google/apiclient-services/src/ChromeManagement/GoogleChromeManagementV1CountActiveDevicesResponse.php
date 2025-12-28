<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountActiveDevicesResponse extends \Google\Model
{
  
  public $sevenDaysCount;
  
  public $thirtyDaysCount;

  
  public function setSevenDaysCount($sevenDaysCount)
  {
    $this->sevenDaysCount = $sevenDaysCount;
  }
  
  public function getSevenDaysCount()
  {
    return $this->sevenDaysCount;
  }
  
  public function setThirtyDaysCount($thirtyDaysCount)
  {
    $this->thirtyDaysCount = $thirtyDaysCount;
  }
  
  public function getThirtyDaysCount()
  {
    return $this->thirtyDaysCount;
  }
}


class_alias(GoogleChromeManagementV1CountActiveDevicesResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountActiveDevicesResponse');
