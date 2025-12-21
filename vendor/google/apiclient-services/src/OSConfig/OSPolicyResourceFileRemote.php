<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceFileRemote extends \Google\Model
{
  
  public $sha256Checksum;
  
  public $uri;

  
  public function setSha256Checksum($sha256Checksum)
  {
    $this->sha256Checksum = $sha256Checksum;
  }
  
  public function getSha256Checksum()
  {
    return $this->sha256Checksum;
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


class_alias(OSPolicyResourceFileRemote::class, 'Google_Service_OSConfig_OSPolicyResourceFileRemote');
