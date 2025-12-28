<?php


namespace Google\Service\Sheets;

class DeleteSheetRequest extends \Google\Model
{
  
  public $sheetId;

  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
}


class_alias(DeleteSheetRequest::class, 'Google_Service_Sheets_DeleteSheetRequest');
