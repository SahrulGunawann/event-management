<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1ApprovalConfig extends \Google\Model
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


class_alias(GoogleDevtoolsCloudbuildV1ApprovalConfig::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1ApprovalConfig');
