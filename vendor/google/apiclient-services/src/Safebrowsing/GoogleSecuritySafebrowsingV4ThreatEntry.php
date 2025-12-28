<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4ThreatEntry extends \Google\Model
{
  
  public $digest;
  
  public $hash;
  
  public $url;

  
  public function setDigest($digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  
  public function getHash()
  {
    return $this->hash;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GoogleSecuritySafebrowsingV4ThreatEntry::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4ThreatEntry');
