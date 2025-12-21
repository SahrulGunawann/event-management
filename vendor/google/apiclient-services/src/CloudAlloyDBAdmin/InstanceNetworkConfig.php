<?php


namespace Google\Service\CloudAlloyDBAdmin;

class InstanceNetworkConfig extends \Google\Collection
{
  protected $collection_key = 'authorizedExternalNetworks';
  
  public $allocatedIpRangeOverride;
  protected $authorizedExternalNetworksType = AuthorizedNetwork::class;
  protected $authorizedExternalNetworksDataType = 'array';
  
  public $enableOutboundPublicIp;
  
  public $enablePublicIp;
  
  public $network;

  
  public function setAllocatedIpRangeOverride($allocatedIpRangeOverride)
  {
    $this->allocatedIpRangeOverride = $allocatedIpRangeOverride;
  }
  
  public function getAllocatedIpRangeOverride()
  {
    return $this->allocatedIpRangeOverride;
  }
  
  public function setAuthorizedExternalNetworks($authorizedExternalNetworks)
  {
    $this->authorizedExternalNetworks = $authorizedExternalNetworks;
  }
  
  public function getAuthorizedExternalNetworks()
  {
    return $this->authorizedExternalNetworks;
  }
  
  public function setEnableOutboundPublicIp($enableOutboundPublicIp)
  {
    $this->enableOutboundPublicIp = $enableOutboundPublicIp;
  }
  
  public function getEnableOutboundPublicIp()
  {
    return $this->enableOutboundPublicIp;
  }
  
  public function setEnablePublicIp($enablePublicIp)
  {
    $this->enablePublicIp = $enablePublicIp;
  }
  
  public function getEnablePublicIp()
  {
    return $this->enablePublicIp;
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


class_alias(InstanceNetworkConfig::class, 'Google_Service_CloudAlloyDBAdmin_InstanceNetworkConfig');
