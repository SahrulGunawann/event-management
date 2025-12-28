<?php


namespace Google\Service\Compute;

class FutureReservationCommitmentInfo extends \Google\Model
{
  public const COMMITMENT_PLAN_INVALID = 'INVALID';
  public const COMMITMENT_PLAN_THIRTY_SIX_MONTH = 'THIRTY_SIX_MONTH';
  public const COMMITMENT_PLAN_TWELVE_MONTH = 'TWELVE_MONTH';
  
  public const PREVIOUS_COMMITMENT_TERMS_EXTEND = 'EXTEND';
  
  public const PREVIOUS_COMMITMENT_TERMS_PREVIOUSCOMMITMENTTERM_UNSPECIFIED = 'PREVIOUSCOMMITMENTTERM_UNSPECIFIED';
  
  public $commitmentName;
  
  public $commitmentPlan;
  
  public $previousCommitmentTerms;

  
  public function setCommitmentName($commitmentName)
  {
    $this->commitmentName = $commitmentName;
  }
  
  public function getCommitmentName()
  {
    return $this->commitmentName;
  }
  
  public function setCommitmentPlan($commitmentPlan)
  {
    $this->commitmentPlan = $commitmentPlan;
  }
  
  public function getCommitmentPlan()
  {
    return $this->commitmentPlan;
  }
  
  public function setPreviousCommitmentTerms($previousCommitmentTerms)
  {
    $this->previousCommitmentTerms = $previousCommitmentTerms;
  }
  
  public function getPreviousCommitmentTerms()
  {
    return $this->previousCommitmentTerms;
  }
}


class_alias(FutureReservationCommitmentInfo::class, 'Google_Service_Compute_FutureReservationCommitmentInfo');
