<?php


namespace Google\Service\Sheets;

class DeleteConditionalFormatRuleResponse extends \Google\Model
{
  protected $ruleType = ConditionalFormatRule::class;
  protected $ruleDataType = '';

  
  public function setRule(ConditionalFormatRule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(DeleteConditionalFormatRuleResponse::class, 'Google_Service_Sheets_DeleteConditionalFormatRuleResponse');
