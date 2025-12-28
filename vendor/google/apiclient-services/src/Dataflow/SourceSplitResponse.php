<?php


namespace Google\Service\Dataflow;

class SourceSplitResponse extends \Google\Collection
{
  
  public const OUTCOME_SOURCE_SPLIT_OUTCOME_UNKNOWN = 'SOURCE_SPLIT_OUTCOME_UNKNOWN';
  
  public const OUTCOME_SOURCE_SPLIT_OUTCOME_USE_CURRENT = 'SOURCE_SPLIT_OUTCOME_USE_CURRENT';
  
  public const OUTCOME_SOURCE_SPLIT_OUTCOME_SPLITTING_HAPPENED = 'SOURCE_SPLIT_OUTCOME_SPLITTING_HAPPENED';
  protected $collection_key = 'shards';
  protected $bundlesType = DerivedSource::class;
  protected $bundlesDataType = 'array';
  
  public $outcome;
  protected $shardsType = SourceSplitShard::class;
  protected $shardsDataType = 'array';

  
  public function setBundles($bundles)
  {
    $this->bundles = $bundles;
  }
  
  public function getBundles()
  {
    return $this->bundles;
  }
  
  public function setOutcome($outcome)
  {
    $this->outcome = $outcome;
  }
  
  public function getOutcome()
  {
    return $this->outcome;
  }
  
  public function setShards($shards)
  {
    $this->shards = $shards;
  }
  
  public function getShards()
  {
    return $this->shards;
  }
}


class_alias(SourceSplitResponse::class, 'Google_Service_Dataflow_SourceSplitResponse');
