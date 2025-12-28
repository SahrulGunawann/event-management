<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SummarySuggestionSummarySection extends \Google\Model
{
  
  public $section;
  
  public $summary;

  
  public function setSection($section)
  {
    $this->section = $section;
  }
  
  public function getSection()
  {
    return $this->section;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1SummarySuggestionSummarySection::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SummarySuggestionSummarySection');
