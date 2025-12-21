<?php


namespace Google\Service\ToolResults;

class Environment extends \Google\Collection
{
  protected $collection_key = 'shardSummaries';
  protected $completionTimeType = Timestamp::class;
  protected $completionTimeDataType = '';
  protected $creationTimeType = Timestamp::class;
  protected $creationTimeDataType = '';
  protected $dimensionValueType = EnvironmentDimensionValueEntry::class;
  protected $dimensionValueDataType = 'array';
  
  public $displayName;
  
  public $environmentId;
  protected $environmentResultType = MergedResult::class;
  protected $environmentResultDataType = '';
  
  public $executionId;
  
  public $historyId;
  
  public $projectId;
  protected $resultsStorageType = ResultsStorage::class;
  protected $resultsStorageDataType = '';
  protected $shardSummariesType = ShardSummary::class;
  protected $shardSummariesDataType = 'array';

  
  public function setCompletionTime(Timestamp $completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setCreationTime(Timestamp $creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDimensionValue($dimensionValue)
  {
    $this->dimensionValue = $dimensionValue;
  }
  
  public function getDimensionValue()
  {
    return $this->dimensionValue;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvironmentId($environmentId)
  {
    $this->environmentId = $environmentId;
  }
  
  public function getEnvironmentId()
  {
    return $this->environmentId;
  }
  
  public function setEnvironmentResult(MergedResult $environmentResult)
  {
    $this->environmentResult = $environmentResult;
  }
  
  public function getEnvironmentResult()
  {
    return $this->environmentResult;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setResultsStorage(ResultsStorage $resultsStorage)
  {
    $this->resultsStorage = $resultsStorage;
  }
  
  public function getResultsStorage()
  {
    return $this->resultsStorage;
  }
  
  public function setShardSummaries($shardSummaries)
  {
    $this->shardSummaries = $shardSummaries;
  }
  
  public function getShardSummaries()
  {
    return $this->shardSummaries;
  }
}


class_alias(Environment::class, 'Google_Service_ToolResults_Environment');
