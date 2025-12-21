<?php


namespace Google\Service\Compute;

class InterconnectGroupIntent extends \Google\Model
{
  public const TOPOLOGY_CAPABILITY_NO_SLA = 'NO_SLA';
  public const TOPOLOGY_CAPABILITY_PRODUCTION_CRITICAL = 'PRODUCTION_CRITICAL';
  public const TOPOLOGY_CAPABILITY_PRODUCTION_NON_CRITICAL = 'PRODUCTION_NON_CRITICAL';
  public const TOPOLOGY_CAPABILITY_UNSPECIFIED = 'UNSPECIFIED';
  
  public $topologyCapability;

  
  public function setTopologyCapability($topologyCapability)
  {
    $this->topologyCapability = $topologyCapability;
  }
  
  public function getTopologyCapability()
  {
    return $this->topologyCapability;
  }
}


class_alias(InterconnectGroupIntent::class, 'Google_Service_Compute_InterconnectGroupIntent');
