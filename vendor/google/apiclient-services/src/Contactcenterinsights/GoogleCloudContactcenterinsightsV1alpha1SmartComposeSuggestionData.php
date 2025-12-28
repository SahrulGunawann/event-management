<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SmartComposeSuggestionData extends \Google\Model
{
  
  public $confidenceScore;
  
  public $metadata;
  
  public $queryRecord;
  
  public $suggestion;

  public function setConfidenceScore($confidenceScore)
  {
    $this->confidenceScore = $confidenceScore;
  }
  public function getConfidenceScore()
  {
    return $this->confidenceScore;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setQueryRecord($queryRecord)
  {
    $this->queryRecord = $queryRecord;
  }
  
  public function getQueryRecord()
  {
    return $this->queryRecord;
  }
  
  public function setSuggestion($suggestion)
  {
    $this->suggestion = $suggestion;
  }
  
  public function getSuggestion()
  {
    return $this->suggestion;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1SmartComposeSuggestionData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SmartComposeSuggestionData');
