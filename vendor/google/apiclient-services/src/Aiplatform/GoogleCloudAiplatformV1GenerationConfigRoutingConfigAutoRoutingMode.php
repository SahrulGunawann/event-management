<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerationConfigRoutingConfigAutoRoutingMode extends \Google\Model
{
  
  public const MODEL_ROUTING_PREFERENCE_UNKNOWN = 'UNKNOWN';
  
  public const MODEL_ROUTING_PREFERENCE_PRIORITIZE_QUALITY = 'PRIORITIZE_QUALITY';
  
  public const MODEL_ROUTING_PREFERENCE_BALANCED = 'BALANCED';
  
  public const MODEL_ROUTING_PREFERENCE_PRIORITIZE_COST = 'PRIORITIZE_COST';
  
  public $modelRoutingPreference;

  
  public function setModelRoutingPreference($modelRoutingPreference)
  {
    $this->modelRoutingPreference = $modelRoutingPreference;
  }
  
  public function getModelRoutingPreference()
  {
    return $this->modelRoutingPreference;
  }
}


class_alias(GoogleCloudAiplatformV1GenerationConfigRoutingConfigAutoRoutingMode::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerationConfigRoutingConfigAutoRoutingMode');
