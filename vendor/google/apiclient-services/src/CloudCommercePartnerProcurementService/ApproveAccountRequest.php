<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class ApproveAccountRequest extends \Google\Model
{
  
  public $approvalName;
  
  public $properties;
  
  public $reason;

  
  public function setApprovalName($approvalName)
  {
    $this->approvalName = $approvalName;
  }
  
  public function getApprovalName()
  {
    return $this->approvalName;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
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


class_alias(ApproveAccountRequest::class, 'Google_Service_CloudCommercePartnerProcurementService_ApproveAccountRequest');
