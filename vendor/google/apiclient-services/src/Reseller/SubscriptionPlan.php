<?php


namespace Google\Service\Reseller;

class SubscriptionPlan extends \Google\Model
{
  protected $commitmentIntervalType = SubscriptionPlanCommitmentInterval::class;
  protected $commitmentIntervalDataType = '';
  
  public $isCommitmentPlan;
  
  public $planName;

  
  public function setCommitmentInterval(SubscriptionPlanCommitmentInterval $commitmentInterval)
  {
    $this->commitmentInterval = $commitmentInterval;
  }
  
  public function getCommitmentInterval()
  {
    return $this->commitmentInterval;
  }
  
  public function setIsCommitmentPlan($isCommitmentPlan)
  {
    $this->isCommitmentPlan = $isCommitmentPlan;
  }
  
  public function getIsCommitmentPlan()
  {
    return $this->isCommitmentPlan;
  }
  
  public function setPlanName($planName)
  {
    $this->planName = $planName;
  }
  
  public function getPlanName()
  {
    return $this->planName;
  }
}


class_alias(SubscriptionPlan::class, 'Google_Service_Reseller_SubscriptionPlan');
