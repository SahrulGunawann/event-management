<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SummarySuggestion extends \Google\Collection
{
  protected $collection_key = 'summarySections';
  protected $summarySectionsType = GoogleCloudContactcenterinsightsV1alpha1SummarySuggestionSummarySection::class;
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1SummarySuggestion::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SummarySuggestion');
