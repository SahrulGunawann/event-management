<?php


namespace Google\Service\CloudDeploy;

class AutomationRule extends \Google\Model
{
  protected $advanceRolloutRuleType = AdvanceRolloutRule::class;
  protected $advanceRolloutRuleDataType = '';
  protected $promoteReleaseRuleType = PromoteReleaseRule::class;
  protected $promoteReleaseRuleDataType = '';
  protected $repairRolloutRuleType = RepairRolloutRule::class;
  protected $repairRolloutRuleDataType = '';
  protected $timedPromoteReleaseRuleType = TimedPromoteReleaseRule::class;
  protected $timedPromoteReleaseRuleDataType = '';

  
  public function setAdvanceRolloutRule(AdvanceRolloutRule $advanceRolloutRule)
  {
    $this->advanceRolloutRule = $advanceRolloutRule;
  }
  
  public function getAdvanceRolloutRule()
  {
    return $this->advanceRolloutRule;
  }
  
  public function setPromoteReleaseRule(PromoteReleaseRule $promoteReleaseRule)
  {
    $this->promoteReleaseRule = $promoteReleaseRule;
  }
  
  public function getPromoteReleaseRule()
  {
    return $this->promoteReleaseRule;
  }
  
  public function setRepairRolloutRule(RepairRolloutRule $repairRolloutRule)
  {
    $this->repairRolloutRule = $repairRolloutRule;
  }
  
  public function getRepairRolloutRule()
  {
    return $this->repairRolloutRule;
  }
  
  public function setTimedPromoteReleaseRule(TimedPromoteReleaseRule $timedPromoteReleaseRule)
  {
    $this->timedPromoteReleaseRule = $timedPromoteReleaseRule;
  }
  
  public function getTimedPromoteReleaseRule()
  {
    return $this->timedPromoteReleaseRule;
  }
}


class_alias(AutomationRule::class, 'Google_Service_CloudDeploy_AutomationRule');
