<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingInputs extends \Google\Collection
{
  protected $collection_key = 'unavailableAtForecastColumns';
  
  public $additionalExperiments;
  
  public $availableAtForecastColumns;
  
  public $contextWindow;
  protected $dataGranularityType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingInputsGranularity::class;
  protected $dataGranularityDataType = '';
  
  public $enableProbabilisticInference;
  protected $exportEvaluatedDataItemsConfigType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionExportEvaluatedDataItemsConfig::class;
  protected $exportEvaluatedDataItemsConfigDataType = '';
  
  public $forecastHorizon;
  protected $hierarchyConfigType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHierarchyConfig::class;
  protected $hierarchyConfigDataType = '';
  
  public $holidayRegions;
  
  public $optimizationObjective;
  
  public $quantiles;
  
  public $targetColumn;
  
  public $timeColumn;
  
  public $timeSeriesAttributeColumns;
  
  public $timeSeriesIdentifierColumn;
  
  public $trainBudgetMilliNodeHours;
  protected $transformationsType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingInputsTransformation::class;
  protected $transformationsDataType = 'array';
  
  public $unavailableAtForecastColumns;
  
  public $validationOptions;
  
  public $weightColumn;
  protected $windowConfigType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionWindowConfig::class;
  protected $windowConfigDataType = '';

  
  public function setAdditionalExperiments($additionalExperiments)
  {
    $this->additionalExperiments = $additionalExperiments;
  }
  
  public function getAdditionalExperiments()
  {
    return $this->additionalExperiments;
  }
  
  public function setAvailableAtForecastColumns($availableAtForecastColumns)
  {
    $this->availableAtForecastColumns = $availableAtForecastColumns;
  }
  
  public function getAvailableAtForecastColumns()
  {
    return $this->availableAtForecastColumns;
  }
  
  public function setContextWindow($contextWindow)
  {
    $this->contextWindow = $contextWindow;
  }
  
  public function getContextWindow()
  {
    return $this->contextWindow;
  }
  
  public function setDataGranularity(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingInputsGranularity $dataGranularity)
  {
    $this->dataGranularity = $dataGranularity;
  }
  
  public function getDataGranularity()
  {
    return $this->dataGranularity;
  }
  
  public function setEnableProbabilisticInference($enableProbabilisticInference)
  {
    $this->enableProbabilisticInference = $enableProbabilisticInference;
  }
  
  public function getEnableProbabilisticInference()
  {
    return $this->enableProbabilisticInference;
  }
  
  public function setExportEvaluatedDataItemsConfig(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionExportEvaluatedDataItemsConfig $exportEvaluatedDataItemsConfig)
  {
    $this->exportEvaluatedDataItemsConfig = $exportEvaluatedDataItemsConfig;
  }
  
  public function getExportEvaluatedDataItemsConfig()
  {
    return $this->exportEvaluatedDataItemsConfig;
  }
  
  public function setForecastHorizon($forecastHorizon)
  {
    $this->forecastHorizon = $forecastHorizon;
  }
  
  public function getForecastHorizon()
  {
    return $this->forecastHorizon;
  }
  
  public function setHierarchyConfig(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHierarchyConfig $hierarchyConfig)
  {
    $this->hierarchyConfig = $hierarchyConfig;
  }
  
  public function getHierarchyConfig()
  {
    return $this->hierarchyConfig;
  }
  
  public function setHolidayRegions($holidayRegions)
  {
    $this->holidayRegions = $holidayRegions;
  }
  
  public function getHolidayRegions()
  {
    return $this->holidayRegions;
  }
  
  public function setOptimizationObjective($optimizationObjective)
  {
    $this->optimizationObjective = $optimizationObjective;
  }
  
  public function getOptimizationObjective()
  {
    return $this->optimizationObjective;
  }
  public function setQuantiles($quantiles)
  {
    $this->quantiles = $quantiles;
  }
  public function getQuantiles()
  {
    return $this->quantiles;
  }
  
  public function setTargetColumn($targetColumn)
  {
    $this->targetColumn = $targetColumn;
  }
  
  public function getTargetColumn()
  {
    return $this->targetColumn;
  }
  
  public function setTimeColumn($timeColumn)
  {
    $this->timeColumn = $timeColumn;
  }
  
  public function getTimeColumn()
  {
    return $this->timeColumn;
  }
  
  public function setTimeSeriesAttributeColumns($timeSeriesAttributeColumns)
  {
    $this->timeSeriesAttributeColumns = $timeSeriesAttributeColumns;
  }
  
  public function getTimeSeriesAttributeColumns()
  {
    return $this->timeSeriesAttributeColumns;
  }
  
  public function setTimeSeriesIdentifierColumn($timeSeriesIdentifierColumn)
  {
    $this->timeSeriesIdentifierColumn = $timeSeriesIdentifierColumn;
  }
  
  public function getTimeSeriesIdentifierColumn()
  {
    return $this->timeSeriesIdentifierColumn;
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
  
  public function setUnavailableAtForecastColumns($unavailableAtForecastColumns)
  {
    $this->unavailableAtForecastColumns = $unavailableAtForecastColumns;
  }
  
  public function getUnavailableAtForecastColumns()
  {
    return $this->unavailableAtForecastColumns;
  }
  
  public function setValidationOptions($validationOptions)
  {
    $this->validationOptions = $validationOptions;
  }
  
  public function getValidationOptions()
  {
    return $this->validationOptions;
  }
  
  public function setWeightColumn($weightColumn)
  {
    $this->weightColumn = $weightColumn;
  }
  
  public function getWeightColumn()
  {
    return $this->weightColumn;
  }
  
  public function setWindowConfig(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionWindowConfig $windowConfig)
  {
    $this->windowConfig = $windowConfig;
  }
  
  public function getWindowConfig()
  {
    return $this->windowConfig;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingInputs::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlForecastingInputs');
