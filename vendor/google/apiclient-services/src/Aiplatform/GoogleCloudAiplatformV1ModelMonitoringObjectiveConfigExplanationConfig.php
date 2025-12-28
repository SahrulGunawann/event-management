<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfig extends \Google\Model
{
  
  public $enableFeatureAttributes;
  protected $explanationBaselineType = GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfigExplanationBaseline::class;
  protected $explanationBaselineDataType = '';

  
  public function setEnableFeatureAttributes($enableFeatureAttributes)
  {
    $this->enableFeatureAttributes = $enableFeatureAttributes;
  }
  
  public function getEnableFeatureAttributes()
  {
    return $this->enableFeatureAttributes;
  }
  
  public function setExplanationBaseline(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfigExplanationBaseline $explanationBaseline)
  {
    $this->explanationBaseline = $explanationBaseline;
  }
  
  public function getExplanationBaseline()
  {
    return $this->explanationBaseline;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfig');
