<?php


namespace Google\Service\Compute;

class ReservationBlockPhysicalTopology extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $block;
  
  public $cluster;
  protected $instancesType = ReservationBlockPhysicalTopologyInstance::class;
  protected $instancesDataType = 'array';

  
  public function setBlock($block)
  {
    $this->block = $block;
  }
  
  public function getBlock()
  {
    return $this->block;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
}


class_alias(ReservationBlockPhysicalTopology::class, 'Google_Service_Compute_ReservationBlockPhysicalTopology');
