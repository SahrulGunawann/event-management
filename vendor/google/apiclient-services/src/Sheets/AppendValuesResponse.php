<?php


namespace Google\Service\Sheets;

class AppendValuesResponse extends \Google\Model
{
  
  public $spreadsheetId;
  
  public $tableRange;
  protected $updatesType = UpdateValuesResponse::class;
  protected $updatesDataType = '';

  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
  
  public function setTableRange($tableRange)
  {
    $this->tableRange = $tableRange;
  }
  
  public function getTableRange()
  {
    return $this->tableRange;
  }
  
  public function setUpdates(UpdateValuesResponse $updates)
  {
    $this->updates = $updates;
  }
  
  public function getUpdates()
  {
    return $this->updates;
  }
}


class_alias(AppendValuesResponse::class, 'Google_Service_Sheets_AppendValuesResponse');
