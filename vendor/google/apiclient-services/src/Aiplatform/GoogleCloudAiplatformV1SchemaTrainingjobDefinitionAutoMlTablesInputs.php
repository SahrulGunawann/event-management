<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputs extends \Google\Collection
{
  protected $collection_key = 'transformations';
  
  public $additionalExperiments;
  
  public $disableEarlyStopping;
  protected $exportEvaluatedDataItemsConfigType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionExportEvaluatedDataItemsConfig::class;
  protected $exportEvaluatedDataItemsConfigDataType = '';
  
  public $optimizationObjective;
  
  public $optimizationObjectivePrecisionValue;
  
  public $optimizationObjectiveRecallValue;
  
  public $predictionType;
  
  public $targetColumn;
  
  public $trainBudgetMilliNodeHours;
  protected $transformationsType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputsTransformation::class;
  protected $transformationsDataType = 'array';
  
  public $weightColumnName;

  
  public function setAdditionalExperiments($additionalExperiments)
  {
    $this->additionalExperiments = $additionalExperiments;
  }
  
  public function getAdditionalExperiments()
  {
    return $this->additionalExperiments;
  }
  
  public function setDisableEarlyStopping($disableEarlyStopping)
  {
    $this->disableEarlyStopping = $disableEarlyStopping;
  }
  
  public function getDisableEarlyStopping()
  {
    return $this->disableEarlyStopping;
  }
  
  public function setExportEvaluatedDataItemsConfig(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionExportEvaluatedDataItemsConfig $exportEvaluatedDataItemsConfig)
  {
    $this->exportEvaluatedDataItemsConfig = $exportEvaluatedDataItemsConfig;
  }
  
  public function getExportEvaluatedDataItemsConfig()
  {
    return $this->exportEvaluatedDataItemsConfig;
  }
  
  public function setOptimizationObjective($optimizationObjective)
  {
    $this->optimizationObjective = $optimizationObjective;
  }
  
  public function getOptimizationObjective()
  {
    return $this->optimizationObjective;
  }
  
  public function setOptimizationObjectivePrecisionValue($optimizationObjectivePrecisionValue)
  {
    $this->optimizationObjectivePrecisionValue = $optimizationObjectivePrecisionValue;
  }
  
  public function getOptimizationObjectivePrecisionValue()
  {
    return $this->optimizationObjectivePrecisionValue;
  }
  
  public function setOptimizationObjectiveRecallValue($optimizationObjectiveRecallValue)
  {
    $this->optimizationObjectiveRecallValue = $optimizationObjectiveRecallValue;
  }
  
  public function getOptimizationObjectiveRecallValue()
  {
    return $this->optimizationObjectiveRecallValue;
  }
  
  public function setPredictionType($predictionType)
  {
    $this->predictionType = $predictionType;
  }
  
  public function getPredictionType()
  {
    return $this->predictionType;
  }
  
  public function setTargetColumn($targetColumn)
  {
    $this->targetColumn = $targetColumn;
  }
  
  public function getTargetColumn()
  {
    return $this->targetColumn;
  }
  
  public function setTrainBudgetMilliNodeHours($trainBudgetMilliNodeHours)
  {
    $this->trainBudgetMilliNodeHours = $trainBudgetMilliNodeHours;
  }
  
  public function getTrainBudgetMilliNodeHours()
  {
    return $this->trainBudgetMilliNodeHours;
  }
  
  public function setTransformations($transformations)
  {
    $this->transformations = $transformations;
  }
  
  public function getTransformations()
  {
    return $this->transformations;
  }
  
  public function setWeightColumnName($weightColumnName)
  {
    $this->weightColumnName = $weightColumnName;
  }
  
  public function getWeightColumnName()
  {
    return $this->weightColumnName;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputs::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlTablesInputs');
