<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2ArticleSuggestionModelMetadata extends \Google\Model
{
  
  public const TRAINING_MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const TRAINING_MODEL_TYPE_SMART_REPLY_DUAL_ENCODER_MODEL = 'SMART_REPLY_DUAL_ENCODER_MODEL';
  
  public const TRAINING_MODEL_TYPE_SMART_REPLY_BERT_MODEL = 'SMART_REPLY_BERT_MODEL';
  
  public $trainingModelType;

  
  public function setTrainingModelType($trainingModelType)
  {
    $this->trainingModelType = $trainingModelType;
  }
  
  public function getTrainingModelType()
  {
    return $this->trainingModelType;
  }
}


class_alias(GoogleCloudDialogflowV2ArticleSuggestionModelMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2ArticleSuggestionModelMetadata');
