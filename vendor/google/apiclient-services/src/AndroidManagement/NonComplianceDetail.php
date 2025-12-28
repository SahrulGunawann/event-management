<?php


namespace Google\Service\AndroidManagement;

class NonComplianceDetail extends \Google\Model
{
  
  public const INSTALLATION_FAILURE_REASON_INSTALLATION_FAILURE_REASON_UNSPECIFIED = 'INSTALLATION_FAILURE_REASON_UNSPECIFIED';
  
  public const INSTALLATION_FAILURE_REASON_INSTALLATION_FAILURE_REASON_UNKNOWN = 'INSTALLATION_FAILURE_REASON_UNKNOWN';
  
  public const INSTALLATION_FAILURE_REASON_IN_PROGRESS = 'IN_PROGRESS';
  
  public const INSTALLATION_FAILURE_REASON_NOT_FOUND = 'NOT_FOUND';
  
  public const INSTALLATION_FAILURE_REASON_NOT_COMPATIBLE_WITH_DEVICE = 'NOT_COMPATIBLE_WITH_DEVICE';
  
  public const INSTALLATION_FAILURE_REASON_NOT_APPROVED = 'NOT_APPROVED';
  
  public const INSTALLATION_FAILURE_REASON_PERMISSIONS_NOT_ACCEPTED = 'PERMISSIONS_NOT_ACCEPTED';
  
  public const INSTALLATION_FAILURE_REASON_NOT_AVAILABLE_IN_COUNTRY = 'NOT_AVAILABLE_IN_COUNTRY';
  
  public const INSTALLATION_FAILURE_REASON_NO_LICENSES_REMAINING = 'NO_LICENSES_REMAINING';
  
  public const INSTALLATION_FAILURE_REASON_NOT_ENROLLED = 'NOT_ENROLLED';
  
  public const INSTALLATION_FAILURE_REASON_USER_INVALID = 'USER_INVALID';
  
  public const INSTALLATION_FAILURE_REASON_NETWORK_ERROR_UNRELIABLE_CONNECTION = 'NETWORK_ERROR_UNRELIABLE_CONNECTION';
  
  public const INSTALLATION_FAILURE_REASON_INSUFFICIENT_STORAGE = 'INSUFFICIENT_STORAGE';
  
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
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_SPECIFIC_NON_COMPLIANCE_REASON_UNSPECIFIED = 'SPECIFIC_NON_COMPLIANCE_REASON_UNSPECIFIED';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_PASSWORD_POLICIES_USER_CREDENTIALS_CONFIRMATION_REQUIRED = 'PASSWORD_POLICIES_USER_CREDENTIALS_CONFIRMATION_REQUIRED';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_PASSWORD_POLICIES_PASSWORD_EXPIRED = 'PASSWORD_POLICIES_PASSWORD_EXPIRED';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_PASSWORD_POLICIES_PASSWORD_NOT_SUFFICIENT = 'PASSWORD_POLICIES_PASSWORD_NOT_SUFFICIENT';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_ONC_WIFI_INVALID_VALUE = 'ONC_WIFI_INVALID_VALUE';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_ONC_WIFI_API_LEVEL = 'ONC_WIFI_API_LEVEL';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_ONC_WIFI_INVALID_ENTERPRISE_CONFIG = 'ONC_WIFI_INVALID_ENTERPRISE_CONFIG';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_ONC_WIFI_USER_SHOULD_REMOVE_NETWORK = 'ONC_WIFI_USER_SHOULD_REMOVE_NETWORK';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_ONC_WIFI_KEY_PAIR_ALIAS_NOT_CORRESPONDING_TO_EXISTING_KEY = 'ONC_WIFI_KEY_PAIR_ALIAS_NOT_CORRESPONDING_TO_EXISTING_KEY';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_PERMISSIBLE_USAGE_RESTRICTION = 'PERMISSIBLE_USAGE_RESTRICTION';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_REQUIRED_ACCOUNT_NOT_IN_ENTERPRISE = 'REQUIRED_ACCOUNT_NOT_IN_ENTERPRISE';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_NEW_ACCOUNT_NOT_IN_ENTERPRISE = 'NEW_ACCOUNT_NOT_IN_ENTERPRISE';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_DEFAULT_APPLICATION_SETTING_UNSUPPORTED_SCOPES = 'DEFAULT_APPLICATION_SETTING_UNSUPPORTED_SCOPES';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_DEFAULT_APPLICATION_SETTING_FAILED_FOR_SCOPE = 'DEFAULT_APPLICATION_SETTING_FAILED_FOR_SCOPE';
  
  public const SPECIFIC_NON_COMPLIANCE_REASON_PRIVATE_DNS_HOST_NOT_SERVING = 'PRIVATE_DNS_HOST_NOT_SERVING';
  
  public $currentValue;
  
  public $fieldPath;
  
  public $installationFailureReason;
  
  public $nonComplianceReason;
  
  public $packageName;
  
  public $settingName;
  protected $specificNonComplianceContextType = SpecificNonComplianceContext::class;
  protected $specificNonComplianceContextDataType = '';
  
  public $specificNonComplianceReason;

  
  public function setCurrentValue($currentValue)
  {
    $this->currentValue = $currentValue;
  }
  
  public function getCurrentValue()
  {
    return $this->currentValue;
  }
  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
  }
  
  public function setInstallationFailureReason($installationFailureReason)
  {
    $this->installationFailureReason = $installationFailureReason;
  }
  
  public function getInstallationFailureReason()
  {
    return $this->installationFailureReason;
  }
  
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
  
  public function setSpecificNonComplianceContext(SpecificNonComplianceContext $specificNonComplianceContext)
  {
    $this->specificNonComplianceContext = $specificNonComplianceContext;
  }
  
  public function getSpecificNonComplianceContext()
  {
    return $this->specificNonComplianceContext;
  }
  
  public function setSpecificNonComplianceReason($specificNonComplianceReason)
  {
    $this->specificNonComplianceReason = $specificNonComplianceReason;
  }
  
  public function getSpecificNonComplianceReason()
  {
    return $this->specificNonComplianceReason;
  }
}


class_alias(NonComplianceDetail::class, 'Google_Service_AndroidManagement_NonComplianceDetail');
