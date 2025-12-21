<?php


namespace Google\Service\Sheets;

class BatchUpdateSpreadsheetResponse extends \Google\Collection
{
  protected $collection_key = 'replies';
  protected $repliesType = Response::class;
  protected $repliesDataType = 'array';
  
  public $spreadsheetId;
  protected $updatedSpreadsheetType = Spreadsheet::class;
  protected $updatedSpreadsheetDataType = '';

  
  public function setReplies($replies)
  {
    $this->replies = $replies;
  }
  
  public function getReplies()
  {
    return $this->replies;
  }
  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
  
  public function setUpdatedSpreadsheet(Spreadsheet $updatedSpreadsheet)
  {
    $this->updatedSpreadsheet = $updatedSpreadsheet;
  }
  
  public function getUpdatedSpreadsheet()
  {
    return $this->updatedSpreadsheet;
  }
}


class_alias(BatchUpdateSpreadsheetResponse::class, 'Google_Service_Sheets_BatchUpdateSpreadsheetResponse');
