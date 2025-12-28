<?php


namespace Google\Service\Sheets;

class ClearBasicFilterRequest extends \Google\Model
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


class_alias(ClearBasicFilterRequest::class, 'Google_Service_Sheets_ClearBasicFilterRequest');
