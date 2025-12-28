<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class RejectEntitlementPlanChangeRequest extends \Google\Model
{
  
  public $pendingPlanName;
  
  public $reason;

  
  public function setPendingPlanName($pendingPlanName)
  {
    $this->pendingPlanName = $pendingPlanName;
  }
  
  public function getPendingPlanName()
  {
    return $this->pendingPlanName;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(RejectEntitlementPlanChangeRequest::class, 'Google_Service_CloudCommercePartnerProcurementService_RejectEntitlementPlanChangeRequest');
