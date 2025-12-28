<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1SummarySuggestion extends \Google\Collection
{
  protected $collection_key = 'summarySections';
  protected $summarySectionsType = GoogleCloudContactcenterinsightsV1SummarySuggestionSummarySection::class;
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


class_alias(GoogleCloudContactcenterinsightsV1SummarySuggestion::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1SummarySuggestion');
