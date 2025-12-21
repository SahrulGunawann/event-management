<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1ApprovalConfig extends \Google\Model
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


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1ApprovalConfig::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1ApprovalConfig');
