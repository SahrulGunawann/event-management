<?php


namespace Google\Service\Compute;

class SubnetworkLogConfig extends \Google\Collection
{
  public const AGGREGATION_INTERVAL_INTERVAL_10_MIN = 'INTERVAL_10_MIN';
  public const AGGREGATION_INTERVAL_INTERVAL_15_MIN = 'INTERVAL_15_MIN';
  public const AGGREGATION_INTERVAL_INTERVAL_1_MIN = 'INTERVAL_1_MIN';
  public const AGGREGATION_INTERVAL_INTERVAL_30_SEC = 'INTERVAL_30_SEC';
  public const AGGREGATION_INTERVAL_INTERVAL_5_MIN = 'INTERVAL_5_MIN';
  public const AGGREGATION_INTERVAL_INTERVAL_5_SEC = 'INTERVAL_5_SEC';
  public const METADATA_CUSTOM_METADATA = 'CUSTOM_METADATA';
  public const METADATA_EXCLUDE_ALL_METADATA = 'EXCLUDE_ALL_METADATA';
  public const METADATA_INCLUDE_ALL_METADATA = 'INCLUDE_ALL_METADATA';
  protected $collection_key = 'metadataFields';
  
  public $aggregationInterval;
  
  public $enable;
  
  public $filterExpr;
  
  public $flowSampling;
  
  public $metadata;
  
  public $metadataFields;

  
  public function setAggregationInterval($aggregationInterval)
  {
    $this->aggregationInterval = $aggregationInterval;
  }
  
  public function getAggregationInterval()
  {
    return $this->aggregationInterval;
  }
  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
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
}


class_alias(SubnetworkLogConfig::class, 'Google_Service_Compute_SubnetworkLogConfig');
