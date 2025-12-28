<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1PlayIntegrityConfig extends \Google\Model
{
  protected $accountDetailsType = GoogleFirebaseAppcheckV1PlayIntegrityConfigAccountDetails::class;
  protected $accountDetailsDataType = '';
  protected $appIntegrityType = GoogleFirebaseAppcheckV1PlayIntegrityConfigAppIntegrity::class;
  protected $appIntegrityDataType = '';
  protected $deviceIntegrityType = GoogleFirebaseAppcheckV1PlayIntegrityConfigDeviceIntegrity::class;
  protected $deviceIntegrityDataType = '';
  
  public $name;
  
  public $tokenTtl;

  
  public function setAccountDetails(GoogleFirebaseAppcheckV1PlayIntegrityConfigAccountDetails $accountDetails)
  {
    $this->accountDetails = $accountDetails;
  }
  
  public function getAccountDetails()
  {
    return $this->accountDetails;
  }
  
  public function setAppIntegrity(GoogleFirebaseAppcheckV1PlayIntegrityConfigAppIntegrity $appIntegrity)
  {
    $this->appIntegrity = $appIntegrity;
  }
  
  public function getAppIntegrity()
  {
    return $this->appIntegrity;
  }
  
  public function setDeviceIntegrity(GoogleFirebaseAppcheckV1PlayIntegrityConfigDeviceIntegrity $deviceIntegrity)
  {
    $this->deviceIntegrity = $deviceIntegrity;
  }
  
  public function getDeviceIntegrity()
  {
    return $this->deviceIntegrity;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTokenTtl($tokenTtl)
  {
    $this->tokenTtl = $tokenTtl;
  }
  
  public function getTokenTtl()
  {
    return $this->tokenTtl;
  }
}


class_alias(GoogleFirebaseAppcheckV1PlayIntegrityConfig::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1PlayIntegrityConfig');
