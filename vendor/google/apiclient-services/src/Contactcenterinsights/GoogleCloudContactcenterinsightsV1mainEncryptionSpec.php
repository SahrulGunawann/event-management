<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainEncryptionSpec extends \Google\Model
{
  
  public $kmsKey;
  
  public $name;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainEncryptionSpec::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainEncryptionSpec');
