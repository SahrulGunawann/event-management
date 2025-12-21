<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class RejectAccountRequest extends \Google\Model
{
  
  public $approvalName;
  
  public $reason;

  
  public function setApprovalName($approvalName)
  {
    $this->approvalName = $approvalName;
  }
  
  public function getApprovalName()
  {
    return $this->approvalName;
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


class_alias(RejectAccountRequest::class, 'Google_Service_CloudCommercePartnerProcurementService_RejectAccountRequest');
