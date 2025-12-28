<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4ThreatHitThreatSource extends \Google\Model
{
  
  public $referrer;
  
  public $remoteIp;
  
  public $type;
  
  public $url;

  
  public function setReferrer($referrer)
  {
    $this->referrer = $referrer;
  }
  
  public function getReferrer()
  {
    return $this->referrer;
  }
  
  public function setRemoteIp($remoteIp)
  {
    $this->remoteIp = $remoteIp;
  }
  
  public function getRemoteIp()
  {
    return $this->remoteIp;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(GoogleSecuritySafebrowsingV4ThreatHitThreatSource::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4ThreatHitThreatSource');
