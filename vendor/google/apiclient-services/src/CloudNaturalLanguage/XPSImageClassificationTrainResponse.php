<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSImageClassificationTrainResponse extends \Google\Model
{
  public const STOP_REASON_TRAIN_STOP_REASON_UNSPECIFIED = 'TRAIN_STOP_REASON_UNSPECIFIED';
  public const STOP_REASON_TRAIN_STOP_REASON_BUDGET_REACHED = 'TRAIN_STOP_REASON_BUDGET_REACHED';
  
  public const STOP_REASON_TRAIN_STOP_REASON_MODEL_CONVERGED = 'TRAIN_STOP_REASON_MODEL_CONVERGED';
  
  public const STOP_REASON_TRAIN_STOP_REASON_MODEL_EARLY_STOPPED = 'TRAIN_STOP_REASON_MODEL_EARLY_STOPPED';
  
  public $classCount;
  protected $exportModelSpecType = XPSImageExportModelSpec::class;
  protected $exportModelSpecDataType = '';
  protected $modelArtifactSpecType = XPSImageModelArtifactSpec::class;
  protected $modelArtifactSpecDataType = '';
  protected $modelServingSpecType = XPSImageModelServingSpec::class;
  protected $modelServingSpecDataType = '';
  
  public $stopReason;
  
  public $trainCostInNodeTime;
  
  public $trainCostNodeSeconds;

  
  public function setClassCount($classCount)
  {
    $this->classCount = $classCount;
  }
  
  public function getClassCount()
  {
    return $this->classCount;
  }
  
  public function setExportModelSpec(XPSImageExportModelSpec $exportModelSpec)
  {
    $this->exportModelSpec = $exportModelSpec;
  }
  
  public function getExportModelSpec()
  {
    return $this->exportModelSpec;
  }
  
  public function setModelArtifactSpec(XPSImageModelArtifactSpec $modelArtifactSpec)
  {
    $this->modelArtifactSpec = $modelArtifactSpec;
  }
  
  public function getModelArtifactSpec()
  {
    return $this->modelArtifactSpec;
  }
  
  public function setModelServingSpec(XPSImageModelServingSpec $modelServingSpec)
  {
    $this->modelServingSpec = $modelServingSpec;
  }
  
  public function getModelServingSpec()
  {
    return $this->modelServingSpec;
  }
  
  public function setStopReason($stopReason)
  {
    $this->stopReason = $stopReason;
  }
  
  public function getStopReason()
  {
    return $this->stopReason;
  }
  
  public function setTrainCostInNodeTime($trainCostInNodeTime)
  {
    $this->trainCostInNodeTime = $trainCostInNodeTime;
  }
  
  public function getTrainCostInNodeTime()
  {
    return $this->trainCostInNodeTime;
  }
  
  public function setTrainCostNodeSeconds($trainCostNodeSeconds)
  {
    $this->trainCostNodeSeconds = $trainCostNodeSeconds;
  }
  
  public function getTrainCostNodeSeconds()
  {
    return $this->trainCostNodeSeconds;
  }
}


class_alias(XPSImageClassificationTrainResponse::class, 'Google_Service_CloudNaturalLanguage_XPSImageClassificationTrainResponse');
