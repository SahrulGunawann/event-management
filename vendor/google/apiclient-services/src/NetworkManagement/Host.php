<?php


namespace Google\Service\NetworkManagement;

class Host extends \Google\Collection
{
  protected $collection_key = 'cloudVirtualNetworkIds';
  
  public $cloudInstanceId;
  
  public $cloudProjectId;
  
  public $cloudProvider;
  
  public $cloudRegion;
  
  public $cloudVirtualNetworkIds;
  
  public $cloudVpcId;
  
  public $cloudZone;
  
  public $os;

  
  public function setCloudInstanceId($cloudInstanceId)
  {
    $this->cloudInstanceId = $cloudInstanceId;
  }
  
  public function getCloudInstanceId()
  {
    return $this->cloudInstanceId;
  }
  
  public function setCloudProjectId($cloudProjectId)
  {
    $this->cloudProjectId = $cloudProjectId;
  }
  
  public function getCloudProjectId()
  {
    return $this->cloudProjectId;
  }
  
  public function setCloudProvider($cloudProvider)
  {
    $this->cloudProvider = $cloudProvider;
  }
  
  public function getCloudProvider()
  {
    return $this->cloudProvider;
  }
  
  public function setCloudRegion($cloudRegion)
  {
    $this->cloudRegion = $cloudRegion;
  }
  
  public function getCloudRegion()
  {
    return $this->cloudRegion;
  }
  
  public function setCloudVirtualNetworkIds($cloudVirtualNetworkIds)
  {
    $this->cloudVirtualNetworkIds = $cloudVirtualNetworkIds;
  }
  
  public function getCloudVirtualNetworkIds()
  {
    return $this->cloudVirtualNetworkIds;
  }
  
  public function setCloudVpcId($cloudVpcId)
  {
    $this->cloudVpcId = $cloudVpcId;
  }
  
  public function getCloudVpcId()
  {
    return $this->cloudVpcId;
  }
  
  public function setCloudZone($cloudZone)
  {
    $this->cloudZone = $cloudZone;
  }
  
  public function getCloudZone()
  {
    return $this->cloudZone;
  }
  
  public function setOs($os)
  {
    $this->os = $os;
  }
  
  public function getOs()
  {
    return $this->os;
  }
}


class_alias(Host::class, 'Google_Service_NetworkManagement_Host');
