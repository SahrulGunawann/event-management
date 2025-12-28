<?php


namespace Google\Service\NetworkManagement;

class EffectiveVpcFlowLogsConfig extends \Google\Collection
{
  
  public const AGGREGATION_INTERVAL_AGGREGATION_INTERVAL_UNSPECIFIED = 'AGGREGATION_INTERVAL_UNSPECIFIED';
  
  public const AGGREGATION_INTERVAL_INTERVAL_5_SEC = 'INTERVAL_5_SEC';
  
  public const AGGREGATION_INTERVAL_INTERVAL_30_SEC = 'INTERVAL_30_SEC';
  
  public const AGGREGATION_INTERVAL_INTERVAL_1_MIN = 'INTERVAL_1_MIN';
  
  public const AGGREGATION_INTERVAL_INTERVAL_5_MIN = 'INTERVAL_5_MIN';
  
  public const AGGREGATION_INTERVAL_INTERVAL_10_MIN = 'INTERVAL_10_MIN';
  
  public const AGGREGATION_INTERVAL_INTERVAL_15_MIN = 'INTERVAL_15_MIN';
  
  public const CROSS_PROJECT_METADATA_CROSS_PROJECT_METADATA_UNSPECIFIED = 'CROSS_PROJECT_METADATA_UNSPECIFIED';
  
  public const CROSS_PROJECT_METADATA_CROSS_PROJECT_METADATA_ENABLED = 'CROSS_PROJECT_METADATA_ENABLED';
  
  public const CROSS_PROJECT_METADATA_CROSS_PROJECT_METADATA_DISABLED = 'CROSS_PROJECT_METADATA_DISABLED';
  
  public const METADATA_METADATA_UNSPECIFIED = 'METADATA_UNSPECIFIED';
  
  public const METADATA_INCLUDE_ALL_METADATA = 'INCLUDE_ALL_METADATA';
  
  public const METADATA_EXCLUDE_ALL_METADATA = 'EXCLUDE_ALL_METADATA';
  
  public const METADATA_CUSTOM_METADATA = 'CUSTOM_METADATA';
  
  public const SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const SCOPE_SUBNET = 'SUBNET';
  
  public const SCOPE_COMPUTE_API_SUBNET = 'COMPUTE_API_SUBNET';
  
  public const SCOPE_NETWORK = 'NETWORK';
  
  public const SCOPE_VPN_TUNNEL = 'VPN_TUNNEL';
  
  public const SCOPE_INTERCONNECT_ATTACHMENT = 'INTERCONNECT_ATTACHMENT';
  
  public const SCOPE_ORGANIZATION = 'ORGANIZATION';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  protected $collection_key = 'metadataFields';
  
  public $aggregationInterval;
  
  public $crossProjectMetadata;
  
  public $filterExpr;
  
  public $flowSampling;
  
  public $interconnectAttachment;
  
  public $metadata;
  
  public $metadataFields;
  
  public $name;
  
  public $network;
  
  public $scope;
  
  public $state;
  
  public $subnet;
  
  public $vpnTunnel;

  
  public function setAggregationInterval($aggregationInterval)
  {
    $this->aggregationInterval = $aggregationInterval;
  }
  
  public function getAggregationInterval()
  {
    return $this->aggregationInterval;
  }
  
  public function setCrossProjectMetadata($crossProjectMetadata)
  {
    $this->crossProjectMetadata = $crossProjectMetadata;
  }
  
  public function getCrossProjectMetadata()
  {
    return $this->crossProjectMetadata;
  }
  
  public function setFilterExpr($filterExpr)
  {
    $this->filterExpr = $filterExpr;
  }
  
  public function getFilterExpr()
  {
    return $this->filterExpr;
  }
  
  public function setFlowSampling($flowSampling)
  {
    $this->flowSampling = $flowSampling;
  }
  
  public function getFlowSampling()
  {
    return $this->flowSampling;
  }
  
  public function setInterconnectAttachment($interconnectAttachment)
  {
    $this->interconnectAttachment = $interconnectAttachment;
  }
  
  public function getInterconnectAttachment()
  {
    return $this->interconnectAttachment;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetadataFields($metadataFields)
  {
    $this->metadataFields = $metadataFields;
  }
  
  public function getMetadataFields()
  {
    return $this->metadataFields;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
  
  public function setVpnTunnel($vpnTunnel)
  {
    $this->vpnTunnel = $vpnTunnel;
  }
  
  public function getVpnTunnel()
  {
    return $this->vpnTunnel;
  }
}


class_alias(EffectiveVpcFlowLogsConfig::class, 'Google_Service_NetworkManagement_EffectiveVpcFlowLogsConfig');
