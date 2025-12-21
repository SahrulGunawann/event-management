<?php


namespace Google\Service\Sheets;

class UpdateConditionalFormatRuleResponse extends \Google\Model
{
  
  public $newIndex;
  protected $newRuleType = ConditionalFormatRule::class;
  protected $newRuleDataType = '';
  
  public $oldIndex;
  protected $oldRuleType = ConditionalFormatRule::class;
  protected $oldRuleDataType = '';

  
  public function setNewIndex($newIndex)
  {
    $this->newIndex = $newIndex;
  }
  
  public function getNewIndex()
  {
    return $this->newIndex;
  }
  
  public function setNewRule(ConditionalFormatRule $newRule)
  {
    $this->newRule = $newRule;
  }
  
  public function getNewRule()
  {
    return $this->newRule;
  }
  
  public function setOldIndex($oldIndex)
  {
    $this->oldIndex = $oldIndex;
  }
  
  public function getOldIndex()
  {
    return $this->oldIndex;
  }
  
  public function setOldRule(ConditionalFormatRule $oldRule)
  {
    $this->oldRule = $oldRule;
  }
  
  public function getOldRule()
  {
    return $this->oldRule;
  }
}


class_alias(UpdateConditionalFormatRuleResponse::class, 'Google_Service_Sheets_UpdateConditionalFormatRuleResponse');
