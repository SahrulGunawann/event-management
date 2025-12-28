<?php


namespace Google\Service\Compute;

class PacketMirroringForwardingRuleInfo extends \Google\Model
{
  
  public $canonicalUrl;
  
  public $url;

  
  public function setCanonicalUrl($canonicalUrl)
  {
    $this->canonicalUrl = $canonicalUrl;
  }
  
  public function getCanonicalUrl()
  {
    return $this->canonicalUrl;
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


class_alias(PacketMirroringForwardingRuleInfo::class, 'Google_Service_Compute_PacketMirroringForwardingRuleInfo');
