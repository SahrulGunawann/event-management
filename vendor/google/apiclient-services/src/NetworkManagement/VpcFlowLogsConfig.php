<?php


namespace Google\Service\NetworkManagement;

class VpcFlowLogsConfig extends \Google\Collection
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
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const TARGET_RESOURCE_STATE_TARGET_RESOURCE_STATE_UNSPECIFIED = 'TARGET_RESOURCE_STATE_UNSPECIFIED';
  
  public const TARGET_RESOURCE_STATE_TARGET_RESOURCE_EXISTS = 'TARGET_RESOURCE_EXISTS';
  
  public const TARGET_RESOURCE_STATE_TARGET_RESOURCE_DOES_NOT_EXIST = 'TARGET_RESOURCE_DOES_NOT_EXIST';
  protected $collection_key = 'metadataFields';
  
  public $aggregationInterval;
  
  public $createTime;
  
  public $crossProjectMetadata;
  
  public $description;
  
  public $filterExpr;
  
  public $flowSampling;
  
  public $interconnectAttachment;
  
  public $labels;
  
  public $metadata;
  
  public $metadataFields;
  
  public $name;
  
  public $network;
  
  public $state;
  
  public $subnet;
  
  public $targetResourceState;
  
  public $updateTime;
  
  public $vpnTunnel;

  
  public function setAggregationInterval($aggregationInterval)
  {
    $this->aggregationInterval = $aggregationInterval;
  }
  
  public function getAggregationInterval()
  {
    return $this->aggregationInterval;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCrossProjectMetadata($crossProjectMetadata)
  {
    $this->crossProjectMetadata = $crossProjectMetadata;
  }
  
  public function getCrossProjectMetadata()
  {
    return $this->crossProjectMetadata;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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
  
  public function setTargetResourceState($targetResourceState)
  {
    $this->targetResourceState = $targetResourceState;
  }
  
  public function getTargetResourceState()
  {
    return $this->targetResourceState;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(VpcFlowLogsConfig::class, 'Google_Service_NetworkManagement_VpcFlowLogsConfig');
