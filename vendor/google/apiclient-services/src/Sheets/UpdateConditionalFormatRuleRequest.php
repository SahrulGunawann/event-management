<?php


namespace Google\Service\Sheets;

class UpdateConditionalFormatRuleRequest extends \Google\Model
{
  
  public $index;
  
  public $newIndex;
  protected $ruleType = ConditionalFormatRule::class;
  protected $ruleDataType = '';
  
  public $sheetId;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setNewIndex($newIndex)
  {
    $this->newIndex = $newIndex;
  }
  
  public function getNewIndex()
  {
    return $this->newIndex;
  }
  
  public function setRule(ConditionalFormatRule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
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


class_alias(UpdateConditionalFormatRuleRequest::class, 'Google_Service_Sheets_UpdateConditionalFormatRuleRequest');
