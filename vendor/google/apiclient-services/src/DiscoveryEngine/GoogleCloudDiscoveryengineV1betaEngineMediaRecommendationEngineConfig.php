<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfig extends \Google\Model
{
  
  public const TRAINING_STATE_TRAINING_STATE_UNSPECIFIED = 'TRAINING_STATE_UNSPECIFIED';
  
  public const TRAINING_STATE_PAUSED = 'PAUSED';
  
  public const TRAINING_STATE_TRAINING = 'TRAINING';
  protected $engineFeaturesConfigType = GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfigEngineFeaturesConfig::class;
  protected $engineFeaturesConfigDataType = '';
  
  public $optimizationObjective;
  protected $optimizationObjectiveConfigType = GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfigOptimizationObjectiveConfig::class;
  protected $optimizationObjectiveConfigDataType = '';
  
  public $trainingState;
  
  public $type;

  
  public function setEngineFeaturesConfig(GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfigEngineFeaturesConfig $engineFeaturesConfig)
  {
    $this->engineFeaturesConfig = $engineFeaturesConfig;
  }
  
  public function getEngineFeaturesConfig()
  {
    return $this->engineFeaturesConfig;
  }
  
  public function setOptimizationObjective($optimizationObjective)
  {
    $this->optimizationObjective = $optimizationObjective;
  }
  
  public function getOptimizationObjective()
  {
    return $this->optimizationObjective;
  }
  
  public function setOptimizationObjectiveConfig(GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfigOptimizationObjectiveConfig $optimizationObjectiveConfig)
  {
    $this->optimizationObjectiveConfig = $optimizationObjectiveConfig;
  }
  
  public function getOptimizationObjectiveConfig()
  {
    return $this->optimizationObjectiveConfig;
  }
  
  public function setTrainingState($trainingState)
  {
    $this->trainingState = $trainingState;
  }
  
  public function getTrainingState()
  {
    return $this->trainingState;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfig');
