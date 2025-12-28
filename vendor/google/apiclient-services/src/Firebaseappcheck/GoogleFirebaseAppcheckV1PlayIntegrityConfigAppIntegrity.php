<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1PlayIntegrityConfigAppIntegrity extends \Google\Model
{
  
  public $allowUnrecognizedVersion;

  
  public function setAllowUnrecognizedVersion($allowUnrecognizedVersion)
  {
    $this->allowUnrecognizedVersion = $allowUnrecognizedVersion;
  }
  
  public function getAllowUnrecognizedVersion()
  {
    return $this->allowUnrecognizedVersion;
  }
}


class_alias(GoogleFirebaseAppcheckV1PlayIntegrityConfigAppIntegrity::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1PlayIntegrityConfigAppIntegrity');
