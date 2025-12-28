<?php


namespace Google\Service\AndroidManagement;

class SecurityPosture extends \Google\Collection
{
  
  public const DEVICE_POSTURE_POSTURE_UNSPECIFIED = 'POSTURE_UNSPECIFIED';
  
  public const DEVICE_POSTURE_SECURE = 'SECURE';
  
  public const DEVICE_POSTURE_AT_RISK = 'AT_RISK';
  
  public const DEVICE_POSTURE_POTENTIALLY_COMPROMISED = 'POTENTIALLY_COMPROMISED';
  protected $collection_key = 'postureDetails';
  
  public $devicePosture;
  protected $postureDetailsType = PostureDetail::class;
  protected $postureDetailsDataType = 'array';

  
  public function setDevicePosture($devicePosture)
  {
    $this->devicePosture = $devicePosture;
  }
  
  public function getDevicePosture()
  {
    return $this->devicePosture;
  }
  
  public function setPostureDetails($postureDetails)
  {
    $this->postureDetails = $postureDetails;
  }
  
  public function getPostureDetails()
  {
    return $this->postureDetails;
  }
}


class_alias(SecurityPosture::class, 'Google_Service_AndroidManagement_SecurityPosture');
