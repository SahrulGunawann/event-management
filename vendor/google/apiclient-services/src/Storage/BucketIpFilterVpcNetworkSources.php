<?php


namespace Google\Service\Storage;

class BucketIpFilterVpcNetworkSources extends \Google\Collection
{
  protected $collection_key = 'allowedIpCidrRanges';
  
  public $allowedIpCidrRanges;
  
  public $network;

  
  public function setAllowedIpCidrRanges($allowedIpCidrRanges)
  {
    $this->allowedIpCidrRanges = $allowedIpCidrRanges;
  }
  
  public function getAllowedIpCidrRanges()
  {
    return $this->allowedIpCidrRanges;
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


class_alias(BucketIpFilterVpcNetworkSources::class, 'Google_Service_Storage_BucketIpFilterVpcNetworkSources');
