<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IntegratedGradientsAttribution extends \Google\Model
{
  protected $blurBaselineConfigType = GoogleCloudAiplatformV1BlurBaselineConfig::class;
  protected $blurBaselineConfigDataType = '';
  protected $smoothGradConfigType = GoogleCloudAiplatformV1SmoothGradConfig::class;
  protected $smoothGradConfigDataType = '';
  
  public $stepCount;

  
  public function setBlurBaselineConfig(GoogleCloudAiplatformV1BlurBaselineConfig $blurBaselineConfig)
  {
    $this->blurBaselineConfig = $blurBaselineConfig;
  }
  
  public function getBlurBaselineConfig()
  {
    return $this->blurBaselineConfig;
  }
  
  public function setSmoothGradConfig(GoogleCloudAiplatformV1SmoothGradConfig $smoothGradConfig)
  {
    $this->smoothGradConfig = $smoothGradConfig;
  }
  
  public function getSmoothGradConfig()
  {
    return $this->smoothGradConfig;
  }
  
  public function setStepCount($stepCount)
  {
    $this->stepCount = $stepCount;
  }
  
  public function getStepCount()
  {
    return $this->stepCount;
  }
}


class_alias(GoogleCloudAiplatformV1IntegratedGradientsAttribution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IntegratedGradientsAttribution');
