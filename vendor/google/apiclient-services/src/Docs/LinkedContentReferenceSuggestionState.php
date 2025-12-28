<?php


namespace Google\Service\Docs;

class LinkedContentReferenceSuggestionState extends \Google\Model
{
  protected $sheetsChartReferenceSuggestionStateType = SheetsChartReferenceSuggestionState::class;
  protected $sheetsChartReferenceSuggestionStateDataType = '';

  
  public function setSheetsChartReferenceSuggestionState(SheetsChartReferenceSuggestionState $sheetsChartReferenceSuggestionState)
  {
    $this->sheetsChartReferenceSuggestionState = $sheetsChartReferenceSuggestionState;
  }
  
  public function getSheetsChartReferenceSuggestionState()
  {
    return $this->sheetsChartReferenceSuggestionState;
  }
}


class_alias(LinkedContentReferenceSuggestionState::class, 'Google_Service_Docs_LinkedContentReferenceSuggestionState');
