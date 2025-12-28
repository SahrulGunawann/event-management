<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class RejectEntitlementRequest extends \Google\Model
{
  
  public $reason;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(RejectEntitlementRequest::class, 'Google_Service_CloudCommercePartnerProcurementService_RejectEntitlementRequest');
