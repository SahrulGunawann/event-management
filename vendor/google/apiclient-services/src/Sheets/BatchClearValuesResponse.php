<?php


namespace Google\Service\Sheets;

class BatchClearValuesResponse extends \Google\Collection
{
  protected $collection_key = 'clearedRanges';
  
  public $clearedRanges;
  
  public $spreadsheetId;

  
  public function setClearedRanges($clearedRanges)
  {
    $this->clearedRanges = $clearedRanges;
  }
  
  public function getClearedRanges()
  {
    return $this->clearedRanges;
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


class_alias(BatchClearValuesResponse::class, 'Google_Service_Sheets_BatchClearValuesResponse');
