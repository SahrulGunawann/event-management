<?php


namespace Google\Service\NetworkManagement;

class NetworkInfo extends \Google\Model
{
  
  public $displayName;
  
  public $matchedIpRange;
  
  public $matchedSubnetUri;
  
  public $region;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMatchedIpRange($matchedIpRange)
  {
    $this->matchedIpRange = $matchedIpRange;
  }
  
  public function getMatchedIpRange()
  {
    return $this->matchedIpRange;
  }
  
  public function setMatchedSubnetUri($matchedSubnetUri)
  {
    $this->matchedSubnetUri = $matchedSubnetUri;
  }
  
  public function getMatchedSubnetUri()
  {
    return $this->matchedSubnetUri;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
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


class_alias(NetworkInfo::class, 'Google_Service_NetworkManagement_NetworkInfo');
