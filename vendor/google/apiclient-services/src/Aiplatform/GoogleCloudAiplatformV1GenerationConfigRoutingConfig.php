<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerationConfigRoutingConfig extends \Google\Model
{
  protected $autoModeType = GoogleCloudAiplatformV1GenerationConfigRoutingConfigAutoRoutingMode::class;
  protected $autoModeDataType = '';
  protected $manualModeType = GoogleCloudAiplatformV1GenerationConfigRoutingConfigManualRoutingMode::class;
  protected $manualModeDataType = '';

  
  public function setAutoMode(GoogleCloudAiplatformV1GenerationConfigRoutingConfigAutoRoutingMode $autoMode)
  {
    $this->autoMode = $autoMode;
  }
  
  public function getAutoMode()
  {
    return $this->autoMode;
  }
  
  public function setManualMode(GoogleCloudAiplatformV1GenerationConfigRoutingConfigManualRoutingMode $manualMode)
  {
    $this->manualMode = $manualMode;
  }
  
  public function getManualMode()
  {
    return $this->manualMode;
  }
}


class_alias(GoogleCloudAiplatformV1GenerationConfigRoutingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerationConfigRoutingConfig');
