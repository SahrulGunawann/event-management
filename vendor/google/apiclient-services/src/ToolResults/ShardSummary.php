<?php


namespace Google\Service\ToolResults;

class ShardSummary extends \Google\Collection
{
  protected $collection_key = 'runs';
  protected $runsType = StepSummary::class;
  protected $runsDataType = 'array';
  protected $shardResultType = MergedResult::class;
  protected $shardResultDataType = '';

  
  public function setRuns($runs)
  {
    $this->runs = $runs;
  }
  
  public function getRuns()
  {
    return $this->runs;
  }
  
  public function setShardResult(MergedResult $shardResult)
  {
    $this->shardResult = $shardResult;
  }
  
  public function getShardResult()
  {
    return $this->shardResult;
  }
}


class_alias(ShardSummary::class, 'Google_Service_ToolResults_ShardSummary');
