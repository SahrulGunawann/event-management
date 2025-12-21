<?php


namespace Google\Service\AlertCenter;

class DlpRuleViolation extends \Google\Model
{
  protected $ruleViolationInfoType = RuleViolationInfo::class;
  protected $ruleViolationInfoDataType = '';

  
  public function setRuleViolationInfo(RuleViolationInfo $ruleViolationInfo)
  {
    $this->ruleViolationInfo = $ruleViolationInfo;
  }
  
  public function getRuleViolationInfo()
  {
    return $this->ruleViolationInfo;
  }
}


class_alias(DlpRuleViolation::class, 'Google_Service_AlertCenter_DlpRuleViolation');
