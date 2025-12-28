<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelectorSummarizationConfig extends \Google\Model
{
  
  public const SUMMARIZATION_MODEL_SUMMARIZATION_MODEL_UNSPECIFIED = 'SUMMARIZATION_MODEL_UNSPECIFIED';
  
  public const SUMMARIZATION_MODEL_BASELINE_MODEL = 'BASELINE_MODEL';
  
  public const SUMMARIZATION_MODEL_BASELINE_MODEL_V2_0 = 'BASELINE_MODEL_V2_0';
  
  public $conversationProfile;
  
  public $generator;
  
  public $summarizationModel;

  
  public function setConversationProfile($conversationProfile)
  {
    $this->conversationProfile = $conversationProfile;
  }
  
  public function getConversationProfile()
  {
    return $this->conversationProfile;
  }
  
  public function setGenerator($generator)
  {
    $this->generator = $generator;
  }
  
  public function getGenerator()
  {
    return $this->generator;
  }
  
  public function setSummarizationModel($summarizationModel)
  {
    $this->summarizationModel = $summarizationModel;
  }
  
  public function getSummarizationModel()
  {
    return $this->summarizationModel;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelectorSummarizationConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelectorSummarizationConfig');
