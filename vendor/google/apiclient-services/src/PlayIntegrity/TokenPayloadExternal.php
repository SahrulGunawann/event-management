<?php


namespace Google\Service\PlayIntegrity;

class TokenPayloadExternal extends \Google\Model
{
  protected $accountDetailsType = AccountDetails::class;
  protected $accountDetailsDataType = '';
  protected $appIntegrityType = AppIntegrity::class;
  protected $appIntegrityDataType = '';
  protected $deviceIntegrityType = DeviceIntegrity::class;
  protected $deviceIntegrityDataType = '';
  protected $environmentDetailsType = EnvironmentDetails::class;
  protected $environmentDetailsDataType = '';
  protected $requestDetailsType = RequestDetails::class;
  protected $requestDetailsDataType = '';
  protected $testingDetailsType = TestingDetails::class;
  protected $testingDetailsDataType = '';

  
  public function setAccountDetails(AccountDetails $accountDetails)
  {
    $this->accountDetails = $accountDetails;
  }
  
  public function getAccountDetails()
  {
    return $this->accountDetails;
  }
  
  public function setAppIntegrity(AppIntegrity $appIntegrity)
  {
    $this->appIntegrity = $appIntegrity;
  }
  
  public function getAppIntegrity()
  {
    return $this->appIntegrity;
  }
  
  public function setDeviceIntegrity(DeviceIntegrity $deviceIntegrity)
  {
    $this->deviceIntegrity = $deviceIntegrity;
  }
  
  public function getDeviceIntegrity()
  {
    return $this->deviceIntegrity;
  }
  
  public function setEnvironmentDetails(EnvironmentDetails $environmentDetails)
  {
    $this->environmentDetails = $environmentDetails;
  }
  
  public function getEnvironmentDetails()
  {
    return $this->environmentDetails;
  }
  
  public function setRequestDetails(RequestDetails $requestDetails)
  {
    $this->requestDetails = $requestDetails;
  }
  
  public function getRequestDetails()
  {
    return $this->requestDetails;
  }
  
  public function setTestingDetails(TestingDetails $testingDetails)
  {
    $this->testingDetails = $testingDetails;
  }
  
  public function getTestingDetails()
  {
    return $this->testingDetails;
  }
}


class_alias(TokenPayloadExternal::class, 'Google_Service_PlayIntegrity_TokenPayloadExternal');
