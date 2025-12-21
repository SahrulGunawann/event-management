<?php


namespace Google\Service\Sheets;

class AddConditionalFormatRuleRequest extends \Google\Model
{
  
  public $index;
  protected $ruleType = ConditionalFormatRule::class;
  protected $ruleDataType = '';

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setRule(ConditionalFormatRule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(AddConditionalFormatRuleRequest::class, 'Google_Service_Sheets_AddConditionalFormatRuleRequest');
