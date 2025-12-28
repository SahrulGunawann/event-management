<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfigOptimizationObjectiveConfig extends \Google\Model
{
  
  public $targetField;
  
  public $targetFieldValueFloat;

  
  public function setTargetField($targetField)
  {
    $this->targetField = $targetField;
  }
  
  public function getTargetField()
  {
    return $this->targetField;
  }
  
  public function setTargetFieldValueFloat($targetFieldValueFloat)
  {
    $this->targetFieldValueFloat = $targetFieldValueFloat;
  }
  
  public function getTargetFieldValueFloat()
  {
    return $this->targetFieldValueFloat;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfigOptimizationObjectiveConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaEngineMediaRecommendationEngineConfigOptimizationObjectiveConfig');
