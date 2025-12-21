<?php


namespace Google\Service\Sheets;

class CopySheetToAnotherSpreadsheetRequest extends \Google\Model
{
  
  public $destinationSpreadsheetId;

  
  public function setDestinationSpreadsheetId($destinationSpreadsheetId)
  {
    $this->destinationSpreadsheetId = $destinationSpreadsheetId;
  }
  
  public function getDestinationSpreadsheetId()
  {
    return $this->destinationSpreadsheetId;
  }
}


class_alias(CopySheetToAnotherSpreadsheetRequest::class, 'Google_Service_Sheets_CopySheetToAnotherSpreadsheetRequest');
