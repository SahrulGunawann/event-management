<?php


namespace Google\Service\OnDemandScanning;

class GrafeasV1SlsaProvenance02SlsaMaterial extends \Google\Model
{
  
  public $digest;
  
  public $uri;

  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GrafeasV1SlsaProvenance02SlsaMaterial::class, 'Google_Service_OnDemandScanning_GrafeasV1SlsaProvenance02SlsaMaterial');
