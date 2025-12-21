<?php


namespace Google\Service\AndroidPublisher;

class InstallmentPlan extends \Google\Model
{
  
  public $initialCommittedPaymentsCount;
  protected $pendingCancellationType = PendingCancellation::class;
  protected $pendingCancellationDataType = '';
  
  public $remainingCommittedPaymentsCount;
  
  public $subsequentCommittedPaymentsCount;

  
  public function setInitialCommittedPaymentsCount($initialCommittedPaymentsCount)
  {
    $this->initialCommittedPaymentsCount = $initialCommittedPaymentsCount;
  }
  
  public function getInitialCommittedPaymentsCount()
  {
    return $this->initialCommittedPaymentsCount;
  }
  
  public function setPendingCancellation(PendingCancellation $pendingCancellation)
  {
    $this->pendingCancellation = $pendingCancellation;
  }
  
  public function getPendingCancellation()
  {
    return $this->pendingCancellation;
  }
  
  public function setRemainingCommittedPaymentsCount($remainingCommittedPaymentsCount)
  {
    $this->remainingCommittedPaymentsCount = $remainingCommittedPaymentsCount;
  }
  
  public function getRemainingCommittedPaymentsCount()
  {
    return $this->remainingCommittedPaymentsCount;
  }
  
  public function setSubsequentCommittedPaymentsCount($subsequentCommittedPaymentsCount)
  {
    $this->subsequentCommittedPaymentsCount = $subsequentCommittedPaymentsCount;
  }
  
  public function getSubsequentCommittedPaymentsCount()
  {
    return $this->subsequentCommittedPaymentsCount;
  }
}


class_alias(InstallmentPlan::class, 'Google_Service_AndroidPublisher_InstallmentPlan');
