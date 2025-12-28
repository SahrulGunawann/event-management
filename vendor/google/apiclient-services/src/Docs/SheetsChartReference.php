<?php


namespace Google\Service\Docs;

class SheetsChartReference extends \Google\Model
{
  
  public $chartId;
  
  public $spreadsheetId;

  
  public function setChartId($chartId)
  {
    $this->chartId = $chartId;
  }
  
  public function getChartId()
  {
    return $this->chartId;
  }
  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
}


class_alias(SheetsChartReference::class, 'Google_Service_Docs_SheetsChartReference');
