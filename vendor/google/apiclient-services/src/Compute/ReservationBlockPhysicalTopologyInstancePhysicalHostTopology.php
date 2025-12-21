<?php


namespace Google\Service\Compute;

class ReservationBlockPhysicalTopologyInstancePhysicalHostTopology extends \Google\Model
{
  
  public $host;
  
  public $subBlock;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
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


class_alias(ReservationBlockPhysicalTopologyInstancePhysicalHostTopology::class, 'Google_Service_Compute_ReservationBlockPhysicalTopologyInstancePhysicalHostTopology');
