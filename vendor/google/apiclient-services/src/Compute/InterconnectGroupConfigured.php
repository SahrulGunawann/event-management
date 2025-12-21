<?php


namespace Google\Service\Compute;

class InterconnectGroupConfigured extends \Google\Model
{
  protected $topologyCapabilityType = InterconnectGroupConfiguredTopologyCapability::class;
  protected $topologyCapabilityDataType = '';

  
  public function setTopologyCapability(InterconnectGroupConfiguredTopologyCapability $topologyCapability)
  {
    $this->topologyCapability = $topologyCapability;
  }
  
  public function getTopologyCapability()
  {
    return $this->topologyCapability;
  }
}


class_alias(InterconnectGroupConfigured::class, 'Google_Service_Compute_InterconnectGroupConfigured');
