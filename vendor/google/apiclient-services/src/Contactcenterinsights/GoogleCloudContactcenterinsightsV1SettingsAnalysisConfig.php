<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1SettingsAnalysisConfig extends \Google\Model
{
  protected $annotatorSelectorType = GoogleCloudContactcenterinsightsV1AnnotatorSelector::class;
  protected $annotatorSelectorDataType = '';
  
  public $runtimeIntegrationAnalysisPercentage;
  
  public $uploadConversationAnalysisPercentage;

  
  public function setAnnotatorSelector(GoogleCloudContactcenterinsightsV1AnnotatorSelector $annotatorSelector)
  {
    $this->annotatorSelector = $annotatorSelector;
  }
  
  public function getAnnotatorSelector()
  {
    return $this->annotatorSelector;
  }
  public function setRuntimeIntegrationAnalysisPercentage($runtimeIntegrationAnalysisPercentage)
  {
    $this->runtimeIntegrationAnalysisPercentage = $runtimeIntegrationAnalysisPercentage;
  }
  public function getRuntimeIntegrationAnalysisPercentage()
  {
    return $this->runtimeIntegrationAnalysisPercentage;
  }
  public function setUploadConversationAnalysisPercentage($uploadConversationAnalysisPercentage)
  {
    $this->uploadConversationAnalysisPercentage = $uploadConversationAnalysisPercentage;
  }
  public function getUploadConversationAnalysisPercentage()
  {
    return $this->uploadConversationAnalysisPercentage;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1SettingsAnalysisConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1SettingsAnalysisConfig');
