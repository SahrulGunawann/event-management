<?php


namespace Google\Service\AndroidManagement;

class CommonCriteriaModeInfo extends \Google\Model
{
  
  public const COMMON_CRITERIA_MODE_STATUS_COMMON_CRITERIA_MODE_STATUS_UNKNOWN = 'COMMON_CRITERIA_MODE_STATUS_UNKNOWN';
  
  public const COMMON_CRITERIA_MODE_STATUS_COMMON_CRITERIA_MODE_DISABLED = 'COMMON_CRITERIA_MODE_DISABLED';
  
  public const COMMON_CRITERIA_MODE_STATUS_COMMON_CRITERIA_MODE_ENABLED = 'COMMON_CRITERIA_MODE_ENABLED';
  
  public const POLICY_SIGNATURE_VERIFICATION_STATUS_POLICY_SIGNATURE_VERIFICATION_STATUS_UNSPECIFIED = 'POLICY_SIGNATURE_VERIFICATION_STATUS_UNSPECIFIED';
  
  public const POLICY_SIGNATURE_VERIFICATION_STATUS_POLICY_SIGNATURE_VERIFICATION_DISABLED = 'POLICY_SIGNATURE_VERIFICATION_DISABLED';
  
  public const POLICY_SIGNATURE_VERIFICATION_STATUS_POLICY_SIGNATURE_VERIFICATION_SUCCEEDED = 'POLICY_SIGNATURE_VERIFICATION_SUCCEEDED';
  
  public const POLICY_SIGNATURE_VERIFICATION_STATUS_POLICY_SIGNATURE_VERIFICATION_NOT_SUPPORTED = 'POLICY_SIGNATURE_VERIFICATION_NOT_SUPPORTED';
  
  public const POLICY_SIGNATURE_VERIFICATION_STATUS_POLICY_SIGNATURE_VERIFICATION_FAILED = 'POLICY_SIGNATURE_VERIFICATION_FAILED';
  
  public $commonCriteriaModeStatus;
  
  public $policySignatureVerificationStatus;

  
  public function setCommonCriteriaModeStatus($commonCriteriaModeStatus)
  {
    $this->commonCriteriaModeStatus = $commonCriteriaModeStatus;
  }
  
  public function getCommonCriteriaModeStatus()
  {
    return $this->commonCriteriaModeStatus;
  }
  
  public function setPolicySignatureVerificationStatus($policySignatureVerificationStatus)
  {
    $this->policySignatureVerificationStatus = $policySignatureVerificationStatus;
  }
  
  public function getPolicySignatureVerificationStatus()
  {
    return $this->policySignatureVerificationStatus;
  }
}


class_alias(CommonCriteriaModeInfo::class, 'Google_Service_AndroidManagement_CommonCriteriaModeInfo');
