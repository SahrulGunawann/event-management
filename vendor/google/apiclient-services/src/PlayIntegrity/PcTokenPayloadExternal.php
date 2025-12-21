<?php


namespace Google\Service\PlayIntegrity;

class PcTokenPayloadExternal extends \Google\Model
{
  protected $accountDetailsType = PcAccountDetails::class;
  protected $accountDetailsDataType = '';
  protected $deviceIntegrityType = PcDeviceIntegrity::class;
  protected $deviceIntegrityDataType = '';
  protected $requestDetailsType = PcRequestDetails::class;
  protected $requestDetailsDataType = '';
  protected $testingDetailsType = PcTestingDetails::class;
  protected $testingDetailsDataType = '';

  
  public function setAccountDetails(PcAccountDetails $accountDetails)
  {
    $this->accountDetails = $accountDetails;
  }
  
  public function getAccountDetails()
  {
    return $this->accountDetails;
  }
  
  public function setDeviceIntegrity(PcDeviceIntegrity $deviceIntegrity)
  {
    $this->deviceIntegrity = $deviceIntegrity;
  }
  
  public function getDeviceIntegrity()
  {
    return $this->deviceIntegrity;
  }
  
  public function setRequestDetails(PcRequestDetails $requestDetails)
  {
    $this->requestDetails = $requestDetails;
  }
  
  public function getRequestDetails()
  {
    return $this->requestDetails;
  }
  
  public function setTestingDetails(PcTestingDetails $testingDetails)
  {
    $this->testingDetails = $testingDetails;
  }
  
  public function getTestingDetails()
  {
    return $this->testingDetails;
  }
}


class_alias(PcTokenPayloadExternal::class, 'Google_Service_PlayIntegrity_PcTokenPayloadExternal');
