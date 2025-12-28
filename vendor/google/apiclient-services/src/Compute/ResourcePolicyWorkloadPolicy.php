<?php


namespace Google\Service\Compute;

class ResourcePolicyWorkloadPolicy extends \Google\Model
{
  
  public const MAX_TOPOLOGY_DISTANCE_BLOCK = 'BLOCK';
  
  public const MAX_TOPOLOGY_DISTANCE_CLUSTER = 'CLUSTER';
  
  public const MAX_TOPOLOGY_DISTANCE_SUBBLOCK = 'SUBBLOCK';
  
  public const TYPE_HIGH_AVAILABILITY = 'HIGH_AVAILABILITY';
  
  public const TYPE_HIGH_THROUGHPUT = 'HIGH_THROUGHPUT';
  
  public $acceleratorTopology;
  
  public $maxTopologyDistance;
  
  public $type;

  
  public function setAcceleratorTopology($acceleratorTopology)
  {
    $this->acceleratorTopology = $acceleratorTopology;
  }
  
  public function getAcceleratorTopology()
  {
    return $this->acceleratorTopology;
  }
  
  public function setMaxTopologyDistance($maxTopologyDistance)
  {
    $this->maxTopologyDistance = $maxTopologyDistance;
  }
  
  public function getMaxTopologyDistance()
  {
    return $this->maxTopologyDistance;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ResourcePolicyWorkloadPolicy::class, 'Google_Service_Compute_ResourcePolicyWorkloadPolicy');
