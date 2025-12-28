<?php


namespace Google\Service\CloudBuild;

class ApprovalConfig extends \Google\Model
{
  
  public $approvalRequired;

  
  public function setApprovalRequired($approvalRequired)
  {
    $this->approvalRequired = $approvalRequired;
  }
  
  public function getApprovalRequired()
  {
    return $this->approvalRequired;
  }
}


class_alias(ApprovalConfig::class, 'Google_Service_CloudBuild_ApprovalConfig');
