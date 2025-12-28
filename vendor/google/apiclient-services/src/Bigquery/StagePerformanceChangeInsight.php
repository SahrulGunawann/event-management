<?php


namespace Google\Service\Bigquery;

class StagePerformanceChangeInsight extends \Google\Model
{
  protected $inputDataChangeType = InputDataChange::class;
  protected $inputDataChangeDataType = '';
  
  public $stageId;

  
  public function setInputDataChange(InputDataChange $inputDataChange)
  {
    $this->inputDataChange = $inputDataChange;
  }
  
  public function getInputDataChange()
  {
    return $this->inputDataChange;
  }
  
  public function setStageId($stageId)
  {
    $this->stageId = $stageId;
  }
  
  public function getStageId()
  {
    return $this->stageId;
  }
}


class_alias(StagePerformanceChangeInsight::class, 'Google_Service_Bigquery_StagePerformanceChangeInsight');
