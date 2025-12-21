<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1GetGeneratorSuggestionResponse extends \Google\Model
{
  protected $generatorSuggestionType = GoogleCloudContactcenterinsightsV1GeneratorSuggestion::class;
  protected $generatorSuggestionDataType = '';

  
  public function setGeneratorSuggestion(GoogleCloudContactcenterinsightsV1GeneratorSuggestion $generatorSuggestion)
  {
    $this->generatorSuggestion = $generatorSuggestion;
  }
  
  public function getGeneratorSuggestion()
  {
    return $this->generatorSuggestion;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1GetGeneratorSuggestionResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1GetGeneratorSuggestionResponse');
