<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCloudKmsConfig extends \Google\Model
{
  
  public $key;
  
  public $keyVersion;
  
  public $kmsLocation;
  
  public $kmsProjectId;
  
  public $kmsRing;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setKeyVersion($keyVersion)
  {
    $this->keyVersion = $keyVersion;
  }
  
  public function getKeyVersion()
  {
    return $this->keyVersion;
  }
  
  public function setKmsLocation($kmsLocation)
  {
    $this->kmsLocation = $kmsLocation;
  }
  
  public function getKmsLocation()
  {
    return $this->kmsLocation;
  }
  
  public function setKmsProjectId($kmsProjectId)
  {
    $this->kmsProjectId = $kmsProjectId;
  }
  
  public function getKmsProjectId()
  {
    return $this->kmsProjectId;
  }
  
  public function setKmsRing($kmsRing)
  {
    $this->kmsRing = $kmsRing;
  }
  
  public function getKmsRing()
  {
    return $this->kmsRing;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCloudKmsConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCloudKmsConfig');
