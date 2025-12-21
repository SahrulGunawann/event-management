<?php


namespace Google\Service\Compute;

class CommitmentResourceStatus extends \Google\Model
{
  
  public $customTermEligibilityEndTimestamp;

  
  public function setCustomTermEligibilityEndTimestamp($customTermEligibilityEndTimestamp)
  {
    $this->customTermEligibilityEndTimestamp = $customTermEligibilityEndTimestamp;
  }
  
  public function getCustomTermEligibilityEndTimestamp()
  {
    return $this->customTermEligibilityEndTimestamp;
  }
}


class_alias(CommitmentResourceStatus::class, 'Google_Service_Compute_CommitmentResourceStatus');
