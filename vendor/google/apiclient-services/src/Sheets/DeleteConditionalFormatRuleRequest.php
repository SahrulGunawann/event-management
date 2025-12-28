<?php


namespace Google\Service\Sheets;

class DeleteConditionalFormatRuleRequest extends \Google\Model
{
  
  public $index;
  
  public $sheetId;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setSheetId($sheetId)
  {
    $this->sheetId = $sheetId;
  }
  
  public function getSheetId()
  {
    return $this->sheetId;
  }
}


class_alias(DeleteConditionalFormatRuleRequest::class, 'Google_Service_Sheets_DeleteConditionalFormatRuleRequest');
