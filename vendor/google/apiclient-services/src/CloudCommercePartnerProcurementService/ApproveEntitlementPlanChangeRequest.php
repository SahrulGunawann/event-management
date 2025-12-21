<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class ApproveEntitlementPlanChangeRequest extends \Google\Model
{
  
  public $pendingPlanName;

  
  public function setPendingPlanName($pendingPlanName)
  {
    $this->pendingPlanName = $pendingPlanName;
  }
  
  public function getPendingPlanName()
  {
    return $this->pendingPlanName;
  }
}


class_alias(ApproveEntitlementPlanChangeRequest::class, 'Google_Service_CloudCommercePartnerProcurementService_ApproveEntitlementPlanChangeRequest');
