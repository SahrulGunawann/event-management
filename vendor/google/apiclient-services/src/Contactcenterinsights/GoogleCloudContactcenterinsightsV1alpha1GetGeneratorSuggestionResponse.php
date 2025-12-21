<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1GetGeneratorSuggestionResponse extends \Google\Model
{
  protected $generatorSuggestionType = GoogleCloudContactcenterinsightsV1alpha1GeneratorSuggestion::class;
  protected $generatorSuggestionDataType = '';

  
  public function setGeneratorSuggestion(GoogleCloudContactcenterinsightsV1alpha1GeneratorSuggestion $generatorSuggestion)
  {
    $this->generatorSuggestion = $generatorSuggestion;
  }
  
  public function getGeneratorSuggestion()
  {
    return $this->generatorSuggestion;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1GetGeneratorSuggestionResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1GetGeneratorSuggestionResponse');
