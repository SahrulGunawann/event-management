<?php


namespace Google\Service\PlayIntegrity;

class DeviceIntegrity extends \Google\Collection
{
  protected $collection_key = 'legacyDeviceRecognitionVerdict';
  protected $deviceAttributesType = DeviceAttributes::class;
  protected $deviceAttributesDataType = '';
  protected $deviceRecallType = DeviceRecall::class;
  protected $deviceRecallDataType = '';
  
  public $deviceRecognitionVerdict;
  
  public $legacyDeviceRecognitionVerdict;
  protected $recentDeviceActivityType = RecentDeviceActivity::class;
  protected $recentDeviceActivityDataType = '';

  
  public function setDeviceAttributes(DeviceAttributes $deviceAttributes)
  {
    $this->deviceAttributes = $deviceAttributes;
  }
  
  public function getDeviceAttributes()
  {
    return $this->deviceAttributes;
  }
  
  public function setDeviceRecall(DeviceRecall $deviceRecall)
  {
    $this->deviceRecall = $deviceRecall;
  }
  
  public function getDeviceRecall()
  {
    return $this->deviceRecall;
  }
  
  public function setDeviceRecognitionVerdict($deviceRecognitionVerdict)
  {
    $this->deviceRecognitionVerdict = $deviceRecognitionVerdict;
  }
  
  public function getDeviceRecognitionVerdict()
  {
    return $this->deviceRecognitionVerdict;
  }
  
  public function setLegacyDeviceRecognitionVerdict($legacyDeviceRecognitionVerdict)
  {
    $this->legacyDeviceRecognitionVerdict = $legacyDeviceRecognitionVerdict;
  }
  
  public function getLegacyDeviceRecognitionVerdict()
  {
    return $this->legacyDeviceRecognitionVerdict;
  }
  
  public function setRecentDeviceActivity(RecentDeviceActivity $recentDeviceActivity)
  {
    $this->recentDeviceActivity = $recentDeviceActivity;
  }
  
  public function getRecentDeviceActivity()
  {
    return $this->recentDeviceActivity;
  }
}


class_alias(DeviceIntegrity::class, 'Google_Service_PlayIntegrity_DeviceIntegrity');
