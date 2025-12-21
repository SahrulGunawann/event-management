<?php


namespace Google\Service\AIPlatformNotebooks;

class NetworkInterface extends \Google\Collection
{
  
  public const NIC_TYPE_NIC_TYPE_UNSPECIFIED = 'NIC_TYPE_UNSPECIFIED';
  
  public const NIC_TYPE_VIRTIO_NET = 'VIRTIO_NET';
  
  public const NIC_TYPE_GVNIC = 'GVNIC';
  protected $collection_key = 'accessConfigs';
  protected $accessConfigsType = AccessConfig::class;
  protected $accessConfigsDataType = 'array';
  
  public $network;
  
  public $nicType;
  
  public $subnet;

  
  public function setAccessConfigs($accessConfigs)
  {
    $this->accessConfigs = $accessConfigs;
  }
  
  public function getAccessConfigs()
  {
    return $this->accessConfigs;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNicType($nicType)
  {
    $this->nicType = $nicType;
  }
  
  public function getNicType()
  {
    return $this->nicType;
  }
  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
}


class_alias(NetworkInterface::class, 'Google_Service_AIPlatformNotebooks_NetworkInterface');
