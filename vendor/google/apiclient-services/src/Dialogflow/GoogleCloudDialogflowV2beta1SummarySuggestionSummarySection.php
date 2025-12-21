<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SummarySuggestionSummarySection extends \Google\Model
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


class_alias(GoogleCloudDialogflowV2beta1SummarySuggestionSummarySection::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SummarySuggestionSummarySection');
