<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1PlayIntegrityConfigDeviceIntegrity extends \Google\Model
{
  
  public const MIN_DEVICE_RECOGNITION_LEVEL_DEVICE_RECOGNITION_LEVEL_UNSPECIFIED = 'DEVICE_RECOGNITION_LEVEL_UNSPECIFIED';
  
  public const MIN_DEVICE_RECOGNITION_LEVEL_NO_INTEGRITY = 'NO_INTEGRITY';
  
  public const MIN_DEVICE_RECOGNITION_LEVEL_MEETS_BASIC_INTEGRITY = 'MEETS_BASIC_INTEGRITY';
  
  public const MIN_DEVICE_RECOGNITION_LEVEL_MEETS_DEVICE_INTEGRITY = 'MEETS_DEVICE_INTEGRITY';
  
  public const MIN_DEVICE_RECOGNITION_LEVEL_MEETS_STRONG_INTEGRITY = 'MEETS_STRONG_INTEGRITY';
  
  public $minDeviceRecognitionLevel;

  
  public function setMinDeviceRecognitionLevel($minDeviceRecognitionLevel)
  {
    $this->minDeviceRecognitionLevel = $minDeviceRecognitionLevel;
  }
  
  public function getMinDeviceRecognitionLevel()
  {
    return $this->minDeviceRecognitionLevel;
  }
}


class_alias(GoogleFirebaseAppcheckV1PlayIntegrityConfigDeviceIntegrity::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1PlayIntegrityConfigDeviceIntegrity');
