<?php


namespace Google\Service\Bigquery;

class BqmlTrainingRun extends \Google\Collection
{
  protected $collection_key = 'iterationResults';
  protected $iterationResultsType = BqmlIterationResult::class;
  protected $iterationResultsDataType = 'array';
  
  public $startTime;
  
  public $state;
  protected $trainingOptionsType = BqmlTrainingRunTrainingOptions::class;
  protected $trainingOptionsDataType = '';

  
  public function setIterationResults($iterationResults)
  {
    $this->iterationResults = $iterationResults;
  }
  
  public function getIterationResults()
  {
    return $this->iterationResults;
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
  
  public function setTrainingOptions(BqmlTrainingRunTrainingOptions $trainingOptions)
  {
    $this->trainingOptions = $trainingOptions;
  }
  
  public function getTrainingOptions()
  {
    return $this->trainingOptions;
  }
}


class_alias(BqmlTrainingRun::class, 'Google_Service_Bigquery_BqmlTrainingRun');
