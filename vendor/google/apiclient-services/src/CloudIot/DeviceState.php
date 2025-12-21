<?php


namespace Google\Service\CloudIot;

class DeviceState extends \Google\Model
{
  
  public $binaryData;
  
  public $updateTime;

  
  public function setBinaryData($binaryData)
  {
    $this->binaryData = $binaryData;
  }
  
  public function getBinaryData()
  {
    return $this->binaryData;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(DeviceState::class, 'Google_Service_CloudIot_DeviceState');
