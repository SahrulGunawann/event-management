<?php


namespace Google\Service\Compute;

class PacketMirroringMirroredResourceInfo extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $instancesType = PacketMirroringMirroredResourceInfoInstanceInfo::class;
  protected $instancesDataType = 'array';
  protected $subnetworksType = PacketMirroringMirroredResourceInfoSubnetInfo::class;
  protected $subnetworksDataType = 'array';
  
  public $tags;

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setSubnetworks($subnetworks)
  {
    $this->subnetworks = $subnetworks;
  }
  
  public function getSubnetworks()
  {
    return $this->subnetworks;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(PacketMirroringMirroredResourceInfo::class, 'Google_Service_Compute_PacketMirroringMirroredResourceInfo');
