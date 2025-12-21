<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoCloudKmsConfig extends \Google\Model
{
  
  public $gcpProjectId;
  
  public $keyName;
  
  public $keyRingName;
  
  public $keyVersionName;
  
  public $locationName;
  
  public $serviceAccount;

  
  public function setGcpProjectId($gcpProjectId)
  {
    $this->gcpProjectId = $gcpProjectId;
  }
  
  public function getGcpProjectId()
  {
    return $this->gcpProjectId;
  }
  
  public function setKeyName($keyName)
  {
    $this->keyName = $keyName;
  }
  
  public function getKeyName()
  {
    return $this->keyName;
  }
  
  public function setKeyRingName($keyRingName)
  {
    $this->keyRingName = $keyRingName;
  }
  
  public function getKeyRingName()
  {
    return $this->keyRingName;
  }
  
  public function setKeyVersionName($keyVersionName)
  {
    $this->keyVersionName = $keyVersionName;
  }
  
  public function getKeyVersionName()
  {
    return $this->keyVersionName;
  }
  
  public function setLocationName($locationName)
  {
    $this->locationName = $locationName;
  }
  
  public function getLocationName()
  {
    return $this->locationName;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(EnterpriseCrmEventbusProtoCloudKmsConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoCloudKmsConfig');
