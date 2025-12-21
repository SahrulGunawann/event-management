<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1alphaContainerHealthDetails extends \Google\Model
{
  
  public $currentConfigVersion;
  
  public $errorMsg;
  
  public $expectedConfigVersion;
  
  public $extendedStatus;

  
  public function setCurrentConfigVersion($currentConfigVersion)
  {
    $this->currentConfigVersion = $currentConfigVersion;
  }
  
  public function getCurrentConfigVersion()
  {
    return $this->currentConfigVersion;
  }
  
  public function setErrorMsg($errorMsg)
  {
    $this->errorMsg = $errorMsg;
  }
  
  public function getErrorMsg()
  {
    return $this->errorMsg;
  }
  
  public function setExpectedConfigVersion($expectedConfigVersion)
  {
    $this->expectedConfigVersion = $expectedConfigVersion;
  }
  
  public function getExpectedConfigVersion()
  {
    return $this->expectedConfigVersion;
  }
  
  public function setExtendedStatus($extendedStatus)
  {
    $this->extendedStatus = $extendedStatus;
  }
  
  public function getExtendedStatus()
  {
    return $this->extendedStatus;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1alphaContainerHealthDetails::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1alphaContainerHealthDetails');
