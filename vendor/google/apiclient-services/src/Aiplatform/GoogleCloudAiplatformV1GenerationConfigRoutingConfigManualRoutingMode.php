<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerationConfigRoutingConfigManualRoutingMode extends \Google\Model
{
  
  public $modelName;

  
  public function setModelName($modelName)
  {
    $this->modelName = $modelName;
  }
  
  public function getModelName()
  {
    return $this->modelName;
  }
}


class_alias(GoogleCloudAiplatformV1GenerationConfigRoutingConfigManualRoutingMode::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerationConfigRoutingConfigManualRoutingMode');
