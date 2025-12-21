<?php


namespace Google\Service\ServiceNetworking;

class SearchRangeRequest extends \Google\Model
{
  
  public $ipPrefixLength;
  
  public $network;

  
  public function setIpPrefixLength($ipPrefixLength)
  {
    $this->ipPrefixLength = $ipPrefixLength;
  }
  
  public function getIpPrefixLength()
  {
    return $this->ipPrefixLength;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
}


class_alias(SearchRangeRequest::class, 'Google_Service_ServiceNetworking_SearchRangeRequest');
