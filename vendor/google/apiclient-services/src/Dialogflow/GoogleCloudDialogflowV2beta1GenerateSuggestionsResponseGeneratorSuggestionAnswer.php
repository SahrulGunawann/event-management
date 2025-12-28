<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1GenerateSuggestionsResponseGeneratorSuggestionAnswer extends \Google\Model
{
  
  public $answerRecord;
  protected $generatorSuggestionType = GoogleCloudDialogflowV2beta1GeneratorSuggestion::class;
  protected $generatorSuggestionDataType = '';
  
  public $sourceGenerator;

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setGeneratorSuggestion(GoogleCloudDialogflowV2beta1GeneratorSuggestion $generatorSuggestion)
  {
    $this->generatorSuggestion = $generatorSuggestion;
  }
  
  public function getGeneratorSuggestion()
  {
    return $this->generatorSuggestion;
  }
  
  public function setSourceGenerator($sourceGenerator)
  {
    $this->sourceGenerator = $sourceGenerator;
  }
  
  public function getSourceGenerator()
  {
    return $this->sourceGenerator;
  }
}


class_alias(GoogleCloudDialogflowV2beta1GenerateSuggestionsResponseGeneratorSuggestionAnswer::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1GenerateSuggestionsResponseGeneratorSuggestionAnswer');
