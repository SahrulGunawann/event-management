<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class SuspendEntitlementRequest extends \Google\Model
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


class_alias(SuspendEntitlementRequest::class, 'Google_Service_CloudCommercePartnerProcurementService_SuspendEntitlementRequest');
