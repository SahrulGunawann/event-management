<?php


namespace Google\Service\Compute;

class InterconnectGroupConfiguredTopologyCapability extends \Google\Collection
{
  public const SUPPORTED_SLA_NO_SLA = 'NO_SLA';
  public const SUPPORTED_SLA_PRODUCTION_CRITICAL = 'PRODUCTION_CRITICAL';
  public const SUPPORTED_SLA_PRODUCTION_NON_CRITICAL = 'PRODUCTION_NON_CRITICAL';
  public const SUPPORTED_SLA_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'intendedCapabilityBlockers';
  protected $intendedCapabilityBlockersType = InterconnectGroupConfiguredTopologyCapabilityIntendedCapabilityBlockers::class;
  protected $intendedCapabilityBlockersDataType = 'array';
  
  public $supportedSla;

  
  public function setIntendedCapabilityBlockers($intendedCapabilityBlockers)
  {
    $this->intendedCapabilityBlockers = $intendedCapabilityBlockers;
  }
  
  public function getIntendedCapabilityBlockers()
  {
    return $this->intendedCapabilityBlockers;
  }
  
  public function setSupportedSla($supportedSla)
  {
    $this->supportedSla = $supportedSla;
  }
  
  public function getSupportedSla()
  {
    return $this->supportedSla;
  }
}


class_alias(InterconnectGroupConfiguredTopologyCapability::class, 'Google_Service_Compute_InterconnectGroupConfiguredTopologyCapability');
