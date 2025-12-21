<?php


namespace Google\Service\AccessApproval;

class CustomerApprovalApprovalPolicy extends \Google\Model
{
  
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_POLICY_UNSPECIFIED = 'JUSTIFICATION_BASED_APPROVAL_POLICY_UNSPECIFIED';
  
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_ENABLED_ALL = 'JUSTIFICATION_BASED_APPROVAL_ENABLED_ALL';
  
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_ENABLED_EXTERNAL_JUSTIFICATIONS = 'JUSTIFICATION_BASED_APPROVAL_ENABLED_EXTERNAL_JUSTIFICATIONS';
  
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_NOT_ENABLED = 'JUSTIFICATION_BASED_APPROVAL_NOT_ENABLED';
  
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_INHERITED = 'JUSTIFICATION_BASED_APPROVAL_INHERITED';
  
  public $justificationBasedApprovalPolicy;

  
  public function setJustificationBasedApprovalPolicy($justificationBasedApprovalPolicy)
  {
    $this->justificationBasedApprovalPolicy = $justificationBasedApprovalPolicy;
  }
  
  public function getJustificationBasedApprovalPolicy()
  {
    return $this->justificationBasedApprovalPolicy;
  }
}


class_alias(CustomerApprovalApprovalPolicy::class, 'Google_Service_AccessApproval_CustomerApprovalApprovalPolicy');
