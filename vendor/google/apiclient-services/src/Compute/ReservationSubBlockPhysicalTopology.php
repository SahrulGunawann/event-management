<?php


namespace Google\Service\Compute;

class ReservationSubBlockPhysicalTopology extends \Google\Model
{
  
  public $block;
  
  public $cluster;
  
  public $subBlock;

  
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
  
  public function setSubBlock($subBlock)
  {
    $this->subBlock = $subBlock;
  }
  
  public function getSubBlock()
  {
    return $this->subBlock;
  }
}


class_alias(ReservationSubBlockPhysicalTopology::class, 'Google_Service_Compute_ReservationSubBlockPhysicalTopology');
