<?php


namespace Google\Service\Gmail;

class KaclsKeyMetadata extends \Google\Model
{
  
  public $kaclsData;
  
  public $kaclsUri;

  
  public function setKaclsData($kaclsData)
  {
    $this->kaclsData = $kaclsData;
  }
  
  public function getKaclsData()
  {
    return $this->kaclsData;
  }
  
  public function setKaclsUri($kaclsUri)
  {
    $this->kaclsUri = $kaclsUri;
  }
  
  public function getKaclsUri()
  {
    return $this->kaclsUri;
  }
}


class_alias(KaclsKeyMetadata::class, 'Google_Service_Gmail_KaclsKeyMetadata');
