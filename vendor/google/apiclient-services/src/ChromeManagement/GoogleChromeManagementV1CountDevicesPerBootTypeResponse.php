<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1CountDevicesPerBootTypeResponse extends \Google\Model
{
  
  public $devBootTypeCount;
  
  public $unreportedBootTypeCount;
  
  public $verifiedBootTypeCount;

  
  public function setDevBootTypeCount($devBootTypeCount)
  {
    $this->devBootTypeCount = $devBootTypeCount;
  }
  
  public function getDevBootTypeCount()
  {
    return $this->devBootTypeCount;
  }
  
  public function setUnreportedBootTypeCount($unreportedBootTypeCount)
  {
    $this->unreportedBootTypeCount = $unreportedBootTypeCount;
  }
  
  public function getUnreportedBootTypeCount()
  {
    return $this->unreportedBootTypeCount;
  }
  
  public function setVerifiedBootTypeCount($verifiedBootTypeCount)
  {
    $this->verifiedBootTypeCount = $verifiedBootTypeCount;
  }
  
  public function getVerifiedBootTypeCount()
  {
    return $this->verifiedBootTypeCount;
  }
}


class_alias(GoogleChromeManagementV1CountDevicesPerBootTypeResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1CountDevicesPerBootTypeResponse');
