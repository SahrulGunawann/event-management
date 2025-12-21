<?php


namespace Google\Service\Sheets;

class ClearValuesResponse extends \Google\Model
{
  
  public $clearedRange;
  
  public $spreadsheetId;

  
  public function setClearedRange($clearedRange)
  {
    $this->clearedRange = $clearedRange;
  }
  
  public function getClearedRange()
  {
    return $this->clearedRange;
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


class_alias(ClearValuesResponse::class, 'Google_Service_Sheets_ClearValuesResponse');
