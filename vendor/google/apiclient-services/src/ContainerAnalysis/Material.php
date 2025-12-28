<?php


namespace Google\Service\ContainerAnalysis;

class Material extends \Google\Model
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


class_alias(Material::class, 'Google_Service_ContainerAnalysis_Material');
