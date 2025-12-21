<?php


namespace Google\Service\ApiKeysService;

class V2AndroidApplication extends \Google\Model
{
  
  public $packageName;
  
  public $sha1Fingerprint;

  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setSha1Fingerprint($sha1Fingerprint)
  {
    $this->sha1Fingerprint = $sha1Fingerprint;
  }
  
  public function getSha1Fingerprint()
  {
    return $this->sha1Fingerprint;
  }
}


class_alias(V2AndroidApplication::class, 'Google_Service_ApiKeysService_V2AndroidApplication');
