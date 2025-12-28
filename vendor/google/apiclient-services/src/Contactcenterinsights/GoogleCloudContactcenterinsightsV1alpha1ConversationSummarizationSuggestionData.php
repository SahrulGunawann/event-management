<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ConversationSummarizationSuggestionData extends \Google\Model
{
  
  public $answerRecord;
  
  public $confidence;
  
  public $conversationModel;
  
  public $generatorId;
  
  public $metadata;
  
  public $text;
  
  public $textSections;

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setConversationModel($conversationModel)
  {
    $this->conversationModel = $conversationModel;
  }
  
  public function getConversationModel()
  {
    return $this->conversationModel;
  }
  
  public function setGeneratorId($generatorId)
  {
    $this->generatorId = $generatorId;
  }
  
  public function getGeneratorId()
  {
    return $this->generatorId;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTextSections($textSections)
  {
    $this->textSections = $textSections;
  }
  
  public function getTextSections()
  {
    return $this->textSections;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1ConversationSummarizationSuggestionData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ConversationSummarizationSuggestionData');
