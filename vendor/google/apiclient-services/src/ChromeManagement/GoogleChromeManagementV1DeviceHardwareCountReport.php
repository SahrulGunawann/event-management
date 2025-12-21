<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1DeviceHardwareCountReport extends \Google\Model
{
  
  public $bucket;
  
  public $count;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
}


class_alias(GoogleChromeManagementV1DeviceHardwareCountReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1DeviceHardwareCountReport');
