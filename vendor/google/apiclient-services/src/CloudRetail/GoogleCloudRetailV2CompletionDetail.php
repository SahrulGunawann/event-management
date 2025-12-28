<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CompletionDetail extends \Google\Model
{
  
  public $completionAttributionToken;
  
  public $selectedPosition;
  
  public $selectedSuggestion;

  
  public function setCompletionAttributionToken($completionAttributionToken)
  {
    $this->completionAttributionToken = $completionAttributionToken;
  }
  
  public function getCompletionAttributionToken()
  {
    return $this->completionAttributionToken;
  }
  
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


class_alias(GoogleCloudRetailV2CompletionDetail::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CompletionDetail');
