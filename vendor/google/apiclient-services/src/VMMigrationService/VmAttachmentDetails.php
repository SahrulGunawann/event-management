<?php


namespace Google\Service\VMMigrationService;

class VmAttachmentDetails extends \Google\Model
{
  
  public $deviceName;

  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
}


class_alias(VmAttachmentDetails::class, 'Google_Service_VMMigrationService_VmAttachmentDetails');
