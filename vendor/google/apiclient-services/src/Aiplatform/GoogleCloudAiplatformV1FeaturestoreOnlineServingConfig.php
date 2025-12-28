<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeaturestoreOnlineServingConfig extends \Google\Model
{
  
  public $fixedNodeCount;
  protected $scalingType = GoogleCloudAiplatformV1FeaturestoreOnlineServingConfigScaling::class;
  protected $scalingDataType = '';

  
  public function setFixedNodeCount($fixedNodeCount)
  {
    $this->fixedNodeCount = $fixedNodeCount;
  }
  
  public function getFixedNodeCount()
  {
    return $this->fixedNodeCount;
  }
  
  public function setScaling(GoogleCloudAiplatformV1FeaturestoreOnlineServingConfigScaling $scaling)
  {
    $this->scaling = $scaling;
  }
  
  public function getScaling()
  {
    return $this->scaling;
  }
}


class_alias(GoogleCloudAiplatformV1FeaturestoreOnlineServingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeaturestoreOnlineServingConfig');
