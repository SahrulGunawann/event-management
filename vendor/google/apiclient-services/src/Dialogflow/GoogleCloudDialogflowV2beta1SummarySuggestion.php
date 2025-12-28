<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SummarySuggestion extends \Google\Collection
{
  protected $collection_key = 'summarySections';
  protected $summarySectionsType = GoogleCloudDialogflowV2beta1SummarySuggestionSummarySection::class;
  protected $summarySectionsDataType = 'array';

  
  public function setSummarySections($summarySections)
  {
    $this->summarySections = $summarySections;
  }
  
  public function getSummarySections()
  {
    return $this->summarySections;
  }
}


class_alias(GoogleCloudDialogflowV2beta1SummarySuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SummarySuggestion');
