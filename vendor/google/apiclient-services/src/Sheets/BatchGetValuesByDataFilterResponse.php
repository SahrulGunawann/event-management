<?php


namespace Google\Service\Sheets;

class BatchGetValuesByDataFilterResponse extends \Google\Collection
{
  protected $collection_key = 'valueRanges';
  
  public $spreadsheetId;
  protected $valueRangesType = MatchedValueRange::class;
  protected $valueRangesDataType = 'array';

  
  public function setSpreadsheetId($spreadsheetId)
  {
    $this->spreadsheetId = $spreadsheetId;
  }
  
  public function getSpreadsheetId()
  {
    return $this->spreadsheetId;
  }
  
  public function setValueRanges($valueRanges)
  {
    $this->valueRanges = $valueRanges;
  }
  
  public function getValueRanges()
  {
    return $this->valueRanges;
  }
}


class_alias(BatchGetValuesByDataFilterResponse::class, 'Google_Service_Sheets_BatchGetValuesByDataFilterResponse');
