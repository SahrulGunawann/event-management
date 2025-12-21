<?php


namespace Google\Service\AndroidManagement;

class NonComplianceDetailCondition extends \Google\Model
{
  
  public const NON_COMPLIANCE_REASON_NON_COMPLIANCE_REASON_UNSPECIFIED = 'NON_COMPLIANCE_REASON_UNSPECIFIED';
  
  public const NON_COMPLIANCE_REASON_API_LEVEL = 'API_LEVEL';
  
  public const NON_COMPLIANCE_REASON_MANAGEMENT_MODE = 'MANAGEMENT_MODE';
  
  public const NON_COMPLIANCE_REASON_USER_ACTION = 'USER_ACTION';
  
  public const NON_COMPLIANCE_REASON_INVALID_VALUE = 'INVALID_VALUE';
  
  public const NON_COMPLIANCE_REASON_APP_NOT_INSTALLED = 'APP_NOT_INSTALLED';
  
  public const NON_COMPLIANCE_REASON_UNSUPPORTED = 'UNSUPPORTED';
  
  public const NON_COMPLIANCE_REASON_APP_INSTALLED = 'APP_INSTALLED';
  
  public const NON_COMPLIANCE_REASON_PENDING = 'PENDING';
  
  public const NON_COMPLIANCE_REASON_APP_INCOMPATIBLE = 'APP_INCOMPATIBLE';
  
  public const NON_COMPLIANCE_REASON_APP_NOT_UPDATED = 'APP_NOT_UPDATED';
  
  public const NON_COMPLIANCE_REASON_DEVICE_INCOMPATIBLE = 'DEVICE_INCOMPATIBLE';
  
  public const NON_COMPLIANCE_REASON_APP_SIGNING_CERT_MISMATCH = 'APP_SIGNING_CERT_MISMATCH';
  
  public const NON_COMPLIANCE_REASON_PROJECT_NOT_PERMITTED = 'PROJECT_NOT_PERMITTED';
  
  public $nonComplianceReason;
  
  public $packageName;
  
  public $settingName;

  
  public function setNonComplianceReason($nonComplianceReason)
  {
    $this->nonComplianceReason = $nonComplianceReason;
  }
  
  public function getNonComplianceReason()
  {
    return $this->nonComplianceReason;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setSettingName($settingName)
  {
    $this->settingName = $settingName;
  }
  
  public function getSettingName()
  {
    return $this->settingName;
  }
}


class_alias(NonComplianceDetailCondition::class, 'Google_Service_AndroidManagement_NonComplianceDetailCondition');
