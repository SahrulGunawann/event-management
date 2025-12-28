<?php


namespace Google\Service\Compute;

class ResourceStatusPhysicalHostTopology extends \Google\Model
{
  
  public $block;
  
  public $cluster;
  
  public $host;
  
  public $subblock;

  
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
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setSubblock($subblock)
  {
    $this->subblock = $subblock;
  }
  
  public function getSubblock()
  {
    return $this->subblock;
  }
}


class_alias(ResourceStatusPhysicalHostTopology::class, 'Google_Service_Compute_ResourceStatusPhysicalHostTopology');
