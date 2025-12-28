<?php


namespace Google\Service\CertificateManager;

class ProvisioningIssue extends \Google\Model
{
  
  public const REASON_REASON_UNSPECIFIED = 'REASON_UNSPECIFIED';
  
  public const REASON_AUTHORIZATION_ISSUE = 'AUTHORIZATION_ISSUE';
  
  public const REASON_RATE_LIMITED = 'RATE_LIMITED';
  
  public $details;
  
  public $reason;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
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


class_alias(ProvisioningIssue::class, 'Google_Service_CertificateManager_ProvisioningIssue');
