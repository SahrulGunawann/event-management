<?php


namespace Google\Service\Bigquery;

class IterationResult extends \Google\Collection
{
  protected $collection_key = 'principalComponentInfos';
  protected $arimaResultType = ArimaResult::class;
  protected $arimaResultDataType = '';
  protected $clusterInfosType = ClusterInfo::class;
  protected $clusterInfosDataType = 'array';
  
  public $durationMs;
  
  public $evalLoss;
  
  public $index;
  
  public $learnRate;
  protected $principalComponentInfosType = PrincipalComponentInfo::class;
  protected $principalComponentInfosDataType = 'array';
  
  public $trainingLoss;

  
  public function setArimaResult(ArimaResult $arimaResult)
  {
    $this->arimaResult = $arimaResult;
  }
  
  public function getArimaResult()
  {
    return $this->arimaResult;
  }
  
  public function setClusterInfos($clusterInfos)
  {
    $this->clusterInfos = $clusterInfos;
  }
  
  public function getClusterInfos()
  {
    return $this->clusterInfos;
  }
  
  public function setDurationMs($durationMs)
  {
    $this->durationMs = $durationMs;
  }
  
  public function getDurationMs()
  {
    return $this->durationMs;
  }
  public function setEvalLoss($evalLoss)
  {
    $this->evalLoss = $evalLoss;
  }
  public function getEvalLoss()
  {
    return $this->evalLoss;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  public function setLearnRate($learnRate)
  {
    $this->learnRate = $learnRate;
  }
  public function getLearnRate()
  {
    return $this->learnRate;
  }
  
  public function setPrincipalComponentInfos($principalComponentInfos)
  {
    $this->principalComponentInfos = $principalComponentInfos;
  }
  
  public function getPrincipalComponentInfos()
  {
    return $this->principalComponentInfos;
  }
  public function setTrainingLoss($trainingLoss)
  {
    $this->trainingLoss = $trainingLoss;
  }
  public function getTrainingLoss()
  {
    return $this->trainingLoss;
  }
}


class_alias(IterationResult::class, 'Google_Service_Bigquery_IterationResult');
