<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1SlsaProvenanceZeroTwoSlsaConfigSource extends \Google\Model
{
  
  public $digest;
  
  public $entryPoint;
  
  public $uri;

  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setEntryPoint($entryPoint)
  {
    $this->entryPoint = $entryPoint;
  }
  
  public function getEntryPoint()
  {
    return $this->entryPoint;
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


class_alias(GrafeasV1SlsaProvenanceZeroTwoSlsaConfigSource::class, 'Google_Service_ContainerAnalysis_GrafeasV1SlsaProvenanceZeroTwoSlsaConfigSource');
