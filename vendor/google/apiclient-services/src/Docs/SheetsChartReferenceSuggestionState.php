<?php


namespace Google\Service\Docs;

class SheetsChartReferenceSuggestionState extends \Google\Model
{
  
  public $chartIdSuggested;
  
  public $spreadsheetIdSuggested;

  
  public function setChartIdSuggested($chartIdSuggested)
  {
    $this->chartIdSuggested = $chartIdSuggested;
  }
  
  public function getChartIdSuggested()
  {
    return $this->chartIdSuggested;
  }
  
  public function setSpreadsheetIdSuggested($spreadsheetIdSuggested)
  {
    $this->spreadsheetIdSuggested = $spreadsheetIdSuggested;
  }
  
  public function getSpreadsheetIdSuggested()
  {
    return $this->spreadsheetIdSuggested;
  }
}


class_alias(SheetsChartReferenceSuggestionState::class, 'Google_Service_Docs_SheetsChartReferenceSuggestionState');
