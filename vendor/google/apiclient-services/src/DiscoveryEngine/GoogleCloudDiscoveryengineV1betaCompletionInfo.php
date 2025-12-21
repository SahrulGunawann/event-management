<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCompletionInfo extends \Google\Model
{
  
  public $selectedPosition;
  
  public $selectedSuggestion;

  
  public function setSelectedPosition($selectedPosition)
  {
    $this->selectedPosition = $selectedPosition;
  }
  
  public function getSelectedPosition()
  {
    return $this->selectedPosition;
  }
  
  public function setSelectedSuggestion($selectedSuggestion)
  {
    $this->selectedSuggestion = $selectedSuggestion;
  }
  
  public function getSelectedSuggestion()
  {
    return $this->selectedSuggestion;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaCompletionInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCompletionInfo');
