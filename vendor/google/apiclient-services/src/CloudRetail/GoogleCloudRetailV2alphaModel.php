<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaModel extends \Google\Collection
{
  
  public const DATA_STATE_DATA_STATE_UNSPECIFIED = 'DATA_STATE_UNSPECIFIED';
  
  public const DATA_STATE_DATA_OK = 'DATA_OK';
  
  public const DATA_STATE_DATA_ERROR = 'DATA_ERROR';
  
  public const FILTERING_OPTION_RECOMMENDATIONS_FILTERING_OPTION_UNSPECIFIED = 'RECOMMENDATIONS_FILTERING_OPTION_UNSPECIFIED';
  
  public const FILTERING_OPTION_RECOMMENDATIONS_FILTERING_DISABLED = 'RECOMMENDATIONS_FILTERING_DISABLED';
  
  public const FILTERING_OPTION_RECOMMENDATIONS_FILTERING_ENABLED = 'RECOMMENDATIONS_FILTERING_ENABLED';
  
  public const PERIODIC_TUNING_STATE_PERIODIC_TUNING_STATE_UNSPECIFIED = 'PERIODIC_TUNING_STATE_UNSPECIFIED';
  
  public const PERIODIC_TUNING_STATE_PERIODIC_TUNING_DISABLED = 'PERIODIC_TUNING_DISABLED';
  
  public const PERIODIC_TUNING_STATE_ALL_TUNING_DISABLED = 'ALL_TUNING_DISABLED';
  
  public const PERIODIC_TUNING_STATE_PERIODIC_TUNING_ENABLED = 'PERIODIC_TUNING_ENABLED';
  
  public const SERVING_STATE_SERVING_STATE_UNSPECIFIED = 'SERVING_STATE_UNSPECIFIED';
  
  public const SERVING_STATE_INACTIVE = 'INACTIVE';
  
  public const SERVING_STATE_ACTIVE = 'ACTIVE';
  
  public const SERVING_STATE_TUNED = 'TUNED';
  
  public const TRAINING_STATE_TRAINING_STATE_UNSPECIFIED = 'TRAINING_STATE_UNSPECIFIED';
  
  public const TRAINING_STATE_PAUSED = 'PAUSED';
  
  public const TRAINING_STATE_TRAINING = 'TRAINING';
  protected $collection_key = 'servingConfigLists';
  
  public $createTime;
  
  public $dataState;
  
  public $displayName;
  
  public $filteringOption;
  
  public $lastTuneTime;
  protected $modelFeaturesConfigType = GoogleCloudRetailV2alphaModelModelFeaturesConfig::class;
  protected $modelFeaturesConfigDataType = '';
  
  public $name;
  
  public $optimizationObjective;
  protected $pageOptimizationConfigType = GoogleCloudRetailV2alphaModelPageOptimizationConfig::class;
  protected $pageOptimizationConfigDataType = '';
  
  public $periodicTuningState;
  protected $servingConfigListsType = GoogleCloudRetailV2alphaModelServingConfigList::class;
  protected $servingConfigListsDataType = 'array';
  
  public $servingState;
  
  public $trainingState;
  
  public $tuningOperation;
  
  public $type;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataState($dataState)
  {
    $this->dataState = $dataState;
  }
  
  public function getDataState()
  {
    return $this->dataState;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFilteringOption($filteringOption)
  {
    $this->filteringOption = $filteringOption;
  }
  
  public function getFilteringOption()
  {
    return $this->filteringOption;
  }
  
  public function setLastTuneTime($lastTuneTime)
  {
    $this->lastTuneTime = $lastTuneTime;
  }
  
  public function getLastTuneTime()
  {
    return $this->lastTuneTime;
  }
  
  public function setModelFeaturesConfig(GoogleCloudRetailV2alphaModelModelFeaturesConfig $modelFeaturesConfig)
  {
    $this->modelFeaturesConfig = $modelFeaturesConfig;
  }
  
  public function getModelFeaturesConfig()
  {
    return $this->modelFeaturesConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptimizationObjective($optimizationObjective)
  {
    $this->optimizationObjective = $optimizationObjective;
  }
  
  public function getOptimizationObjective()
  {
    return $this->optimizationObjective;
  }
  
  public function setPageOptimizationConfig(GoogleCloudRetailV2alphaModelPageOptimizationConfig $pageOptimizationConfig)
  {
    $this->pageOptimizationConfig = $pageOptimizationConfig;
  }
  
  public function getPageOptimizationConfig()
  {
    return $this->pageOptimizationConfig;
  }
  
  public function setPeriodicTuningState($periodicTuningState)
  {
    $this->periodicTuningState = $periodicTuningState;
  }
  
  public function getPeriodicTuningState()
  {
    return $this->periodicTuningState;
  }
  
  public function setServingConfigLists($servingConfigLists)
  {
    $this->servingConfigLists = $servingConfigLists;
  }
  
  public function getServingConfigLists()
  {
    return $this->servingConfigLists;
  }
  
  public function setServingState($servingState)
  {
    $this->servingState = $servingState;
  }
  
  public function getServingState()
  {
    return $this->servingState;
  }
  
  public function setTrainingState($trainingState)
  {
    $this->trainingState = $trainingState;
  }
  
  public function getTrainingState()
  {
    return $this->trainingState;
  }
  
  public function setTuningOperation($tuningOperation)
  {
    $this->tuningOperation = $tuningOperation;
  }
  
  public function getTuningOperation()
  {
    return $this->tuningOperation;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudRetailV2alphaModel::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaModel');
