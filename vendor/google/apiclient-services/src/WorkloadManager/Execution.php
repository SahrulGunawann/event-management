<?php


namespace Google\Service\WorkloadManager;

class Execution extends \Google\Collection
{
  
  public const ENGINE_ENGINE_UNSPECIFIED = 'ENGINE_UNSPECIFIED';
  
  public const ENGINE_ENGINE_SCANNER = 'ENGINE_SCANNER';
  
  public const ENGINE_V2 = 'V2';
  
  public const RUN_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const RUN_TYPE_ONE_TIME = 'ONE_TIME';
  
  public const RUN_TYPE_SCHEDULED = 'SCHEDULED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'ruleResults';
  
  public $endTime;
  
  public $engine;
  
  public $evaluationId;
  protected $externalDataSourcesType = ExternalDataSources::class;
  protected $externalDataSourcesDataType = 'array';
  
  public $inventoryTime;
  
  public $labels;
  
  public $name;
  protected $noticesType = Notice::class;
  protected $noticesDataType = 'array';
  protected $resultSummaryType = Summary::class;
  protected $resultSummaryDataType = '';
  protected $ruleResultsType = RuleExecutionResult::class;
  protected $ruleResultsDataType = 'array';
  
  public $runType;
  
  public $startTime;
  
  public $state;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setEvaluationId($evaluationId)
  {
    $this->evaluationId = $evaluationId;
  }
  
  public function getEvaluationId()
  {
    return $this->evaluationId;
  }
  
  public function setExternalDataSources($externalDataSources)
  {
    $this->externalDataSources = $externalDataSources;
  }
  
  public function getExternalDataSources()
  {
    return $this->externalDataSources;
  }
  
  public function setInventoryTime($inventoryTime)
  {
    $this->inventoryTime = $inventoryTime;
  }
  
  public function getInventoryTime()
  {
    return $this->inventoryTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotices($notices)
  {
    $this->notices = $notices;
  }
  
  public function getNotices()
  {
    return $this->notices;
  }
  
  public function setResultSummary(Summary $resultSummary)
  {
    $this->resultSummary = $resultSummary;
  }
  
  public function getResultSummary()
  {
    return $this->resultSummary;
  }
  
  public function setRuleResults($ruleResults)
  {
    $this->ruleResults = $ruleResults;
  }
  
  public function getRuleResults()
  {
    return $this->ruleResults;
  }
  
  public function setRunType($runType)
  {
    $this->runType = $runType;
  }
  
  public function getRunType()
  {
    return $this->runType;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Execution::class, 'Google_Service_WorkloadManager_Execution');
