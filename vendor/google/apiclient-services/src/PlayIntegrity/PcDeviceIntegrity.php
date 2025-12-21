<?php


namespace Google\Service\PlayIntegrity;

class PcDeviceIntegrity extends \Google\Collection
{
  protected $collection_key = 'deviceRecognitionVerdict';
  
  public $deviceRecognitionVerdict;

  
  public function setDeviceRecognitionVerdict($deviceRecognitionVerdict)
  {
    $this->deviceRecognitionVerdict = $deviceRecognitionVerdict;
  }
  
  public function getDeviceRecognitionVerdict()
  {
    return $this->deviceRecognitionVerdict;
  }
}


class_alias(PcDeviceIntegrity::class, 'Google_Service_PlayIntegrity_PcDeviceIntegrity');
