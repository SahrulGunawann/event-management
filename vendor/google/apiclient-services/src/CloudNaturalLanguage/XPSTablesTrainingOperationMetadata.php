<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesTrainingOperationMetadata extends \Google\Collection
{
  
  public const CREATE_MODEL_STAGE_CREATE_MODEL_STAGE_UNSPECIFIED = 'CREATE_MODEL_STAGE_UNSPECIFIED';
  
  public const CREATE_MODEL_STAGE_DATA_PREPROCESSING = 'DATA_PREPROCESSING';
  
  public const CREATE_MODEL_STAGE_TRAINING = 'TRAINING';
  
  public const CREATE_MODEL_STAGE_EVALUATING = 'EVALUATING';
  
  public const CREATE_MODEL_STAGE_MODEL_POST_PROCESSING = 'MODEL_POST_PROCESSING';
  protected $collection_key = 'trainingObjectivePoints';
  
  public $createModelStage;
  
  public $optimizationObjective;
  protected $topTrialsType = XPSTuningTrial::class;
  protected $topTrialsDataType = 'array';
  
  public $trainBudgetMilliNodeHours;
  protected $trainingObjectivePointsType = XPSTrainingObjectivePoint::class;
  protected $trainingObjectivePointsDataType = 'array';
  
  public $trainingStartTime;

  
  public function setCreateModelStage($createModelStage)
  {
    $this->createModelStage = $createModelStage;
  }
  
  public function getCreateModelStage()
  {
    return $this->createModelStage;
  }
  
  public function setOptimizationObjective($optimizationObjective)
  {
    $this->optimizationObjective = $optimizationObjective;
  }
  
  public function getOptimizationObjective()
  {
    return $this->optimizationObjective;
  }
  
  public function setTopTrials($topTrials)
  {
    $this->topTrials = $topTrials;
  }
  
  public function getTopTrials()
  {
    return $this->topTrials;
  }
  
  public function setTrainBudgetMilliNodeHours($trainBudgetMilliNodeHours)
  {
    $this->trainBudgetMilliNodeHours = $trainBudgetMilliNodeHours;
  }
  
  public function getTrainBudgetMilliNodeHours()
  {
    return $this->trainBudgetMilliNodeHours;
  }
  
  public function setTrainingObjectivePoints($trainingObjectivePoints)
  {
    $this->trainingObjectivePoints = $trainingObjectivePoints;
  }
  
  public function getTrainingObjectivePoints()
  {
    return $this->trainingObjectivePoints;
  }
  
  public function setTrainingStartTime($trainingStartTime)
  {
    $this->trainingStartTime = $trainingStartTime;
  }
  
  public function getTrainingStartTime()
  {
    return $this->trainingStartTime;
  }
}


class_alias(XPSTablesTrainingOperationMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSTablesTrainingOperationMetadata');
