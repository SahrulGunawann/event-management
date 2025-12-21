<?php


namespace Google\Service\AndroidManagement;

class Device extends \Google\Collection
{
  
  public const APPLIED_STATE_DEVICE_STATE_UNSPECIFIED = 'DEVICE_STATE_UNSPECIFIED';
  
  public const APPLIED_STATE_ACTIVE = 'ACTIVE';
  
  public const APPLIED_STATE_DISABLED = 'DISABLED';
  
  public const APPLIED_STATE_DELETED = 'DELETED';
  
  public const APPLIED_STATE_PROVISIONING = 'PROVISIONING';
  
  public const APPLIED_STATE_LOST = 'LOST';
  
  public const APPLIED_STATE_PREPARING_FOR_MIGRATION = 'PREPARING_FOR_MIGRATION';
  
  public const APPLIED_STATE_DEACTIVATED_BY_DEVICE_FINANCE = 'DEACTIVATED_BY_DEVICE_FINANCE';
  
  public const MANAGEMENT_MODE_MANAGEMENT_MODE_UNSPECIFIED = 'MANAGEMENT_MODE_UNSPECIFIED';
  
  public const MANAGEMENT_MODE_DEVICE_OWNER = 'DEVICE_OWNER';
  
  public const MANAGEMENT_MODE_PROFILE_OWNER = 'PROFILE_OWNER';
  
  public const OWNERSHIP_OWNERSHIP_UNSPECIFIED = 'OWNERSHIP_UNSPECIFIED';
  
  public const OWNERSHIP_COMPANY_OWNED = 'COMPANY_OWNED';
  
  public const OWNERSHIP_PERSONALLY_OWNED = 'PERSONALLY_OWNED';
  
  public const STATE_DEVICE_STATE_UNSPECIFIED = 'DEVICE_STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_LOST = 'LOST';
  
  public const STATE_PREPARING_FOR_MIGRATION = 'PREPARING_FOR_MIGRATION';
  
  public const STATE_DEACTIVATED_BY_DEVICE_FINANCE = 'DEACTIVATED_BY_DEVICE_FINANCE';
  protected $collection_key = 'previousDeviceNames';
  
  public $apiLevel;
  protected $applicationReportsType = ApplicationReport::class;
  protected $applicationReportsDataType = 'array';
  protected $appliedPasswordPoliciesType = PasswordRequirements::class;
  protected $appliedPasswordPoliciesDataType = 'array';
  
  public $appliedPolicyName;
  
  public $appliedPolicyVersion;
  
  public $appliedState;
  protected $commonCriteriaModeInfoType = CommonCriteriaModeInfo::class;
  protected $commonCriteriaModeInfoDataType = '';
  protected $defaultApplicationInfoType = DefaultApplicationInfo::class;
  protected $defaultApplicationInfoDataType = 'array';
  protected $deviceSettingsType = DeviceSettings::class;
  protected $deviceSettingsDataType = '';
  protected $disabledReasonType = UserFacingMessage::class;
  protected $disabledReasonDataType = '';
  protected $displaysType = Display::class;
  protected $displaysDataType = 'array';
  protected $dpcMigrationInfoType = DpcMigrationInfo::class;
  protected $dpcMigrationInfoDataType = '';
  
  public $enrollmentTime;
  
  public $enrollmentTokenData;
  
  public $enrollmentTokenName;
  protected $hardwareInfoType = HardwareInfo::class;
  protected $hardwareInfoDataType = '';
  protected $hardwareStatusSamplesType = HardwareStatus::class;
  protected $hardwareStatusSamplesDataType = 'array';
  
  public $lastPolicyComplianceReportTime;
  
  public $lastPolicySyncTime;
  
  public $lastStatusReportTime;
  
  public $managementMode;
  protected $memoryEventsType = MemoryEvent::class;
  protected $memoryEventsDataType = 'array';
  protected $memoryInfoType = MemoryInfo::class;
  protected $memoryInfoDataType = '';
  
  public $name;
  protected $networkInfoType = NetworkInfo::class;
  protected $networkInfoDataType = '';
  protected $nonComplianceDetailsType = NonComplianceDetail::class;
  protected $nonComplianceDetailsDataType = 'array';
  
  public $ownership;
  
  public $policyCompliant;
  
  public $policyName;
  protected $powerManagementEventsType = PowerManagementEvent::class;
  protected $powerManagementEventsDataType = 'array';
  
  public $previousDeviceNames;
  protected $securityPostureType = SecurityPosture::class;
  protected $securityPostureDataType = '';
  protected $softwareInfoType = SoftwareInfo::class;
  protected $softwareInfoDataType = '';
  
  public $state;
  
  public $systemProperties;
  protected $userType = User::class;
  protected $userDataType = '';
  
  public $userName;

  
  public function setApiLevel($apiLevel)
  {
    $this->apiLevel = $apiLevel;
  }
  
  public function getApiLevel()
  {
    return $this->apiLevel;
  }
  
  public function setApplicationReports($applicationReports)
  {
    $this->applicationReports = $applicationReports;
  }
  
  public function getApplicationReports()
  {
    return $this->applicationReports;
  }
  
  public function setAppliedPasswordPolicies($appliedPasswordPolicies)
  {
    $this->appliedPasswordPolicies = $appliedPasswordPolicies;
  }
  
  public function getAppliedPasswordPolicies()
  {
    return $this->appliedPasswordPolicies;
  }
  
  public function setAppliedPolicyName($appliedPolicyName)
  {
    $this->appliedPolicyName = $appliedPolicyName;
  }
  
  public function getAppliedPolicyName()
  {
    return $this->appliedPolicyName;
  }
  
  public function setAppliedPolicyVersion($appliedPolicyVersion)
  {
    $this->appliedPolicyVersion = $appliedPolicyVersion;
  }
  
  public function getAppliedPolicyVersion()
  {
    return $this->appliedPolicyVersion;
  }
  
  public function setAppliedState($appliedState)
  {
    $this->appliedState = $appliedState;
  }
  
  public function getAppliedState()
  {
    return $this->appliedState;
  }
  
  public function setCommonCriteriaModeInfo(CommonCriteriaModeInfo $commonCriteriaModeInfo)
  {
    $this->commonCriteriaModeInfo = $commonCriteriaModeInfo;
  }
  
  public function getCommonCriteriaModeInfo()
  {
    return $this->commonCriteriaModeInfo;
  }
  
  public function setDefaultApplicationInfo($defaultApplicationInfo)
  {
    $this->defaultApplicationInfo = $defaultApplicationInfo;
  }
  
  public function getDefaultApplicationInfo()
  {
    return $this->defaultApplicationInfo;
  }
  
  public function setDeviceSettings(DeviceSettings $deviceSettings)
  {
    $this->deviceSettings = $deviceSettings;
  }
  
  public function getDeviceSettings()
  {
    return $this->deviceSettings;
  }
  
  public function setDisabledReason(UserFacingMessage $disabledReason)
  {
    $this->disabledReason = $disabledReason;
  }
  
  public function getDisabledReason()
  {
    return $this->disabledReason;
  }
  
  public function setDisplays($displays)
  {
    $this->displays = $displays;
  }
  
  public function getDisplays()
  {
    return $this->displays;
  }
  
  public function setDpcMigrationInfo(DpcMigrationInfo $dpcMigrationInfo)
  {
    $this->dpcMigrationInfo = $dpcMigrationInfo;
  }
  
  public function getDpcMigrationInfo()
  {
    return $this->dpcMigrationInfo;
  }
  
  public function setEnrollmentTime($enrollmentTime)
  {
    $this->enrollmentTime = $enrollmentTime;
  }
  
  public function getEnrollmentTime()
  {
    return $this->enrollmentTime;
  }
  
  public function setEnrollmentTokenData($enrollmentTokenData)
  {
    $this->enrollmentTokenData = $enrollmentTokenData;
  }
  
  public function getEnrollmentTokenData()
  {
    return $this->enrollmentTokenData;
  }
  
  public function setEnrollmentTokenName($enrollmentTokenName)
  {
    $this->enrollmentTokenName = $enrollmentTokenName;
  }
  
  public function getEnrollmentTokenName()
  {
    return $this->enrollmentTokenName;
  }
  
  public function setHardwareInfo(HardwareInfo $hardwareInfo)
  {
    $this->hardwareInfo = $hardwareInfo;
  }
  
  public function getHardwareInfo()
  {
    return $this->hardwareInfo;
  }
  
  public function setHardwareStatusSamples($hardwareStatusSamples)
  {
    $this->hardwareStatusSamples = $hardwareStatusSamples;
  }
  
  public function getHardwareStatusSamples()
  {
    return $this->hardwareStatusSamples;
  }
  
  public function setLastPolicyComplianceReportTime($lastPolicyComplianceReportTime)
  {
    $this->lastPolicyComplianceReportTime = $lastPolicyComplianceReportTime;
  }
  
  public function getLastPolicyComplianceReportTime()
  {
    return $this->lastPolicyComplianceReportTime;
  }
  
  public function setLastPolicySyncTime($lastPolicySyncTime)
  {
    $this->lastPolicySyncTime = $lastPolicySyncTime;
  }
  
  public function getLastPolicySyncTime()
  {
    return $this->lastPolicySyncTime;
  }
  
  public function setLastStatusReportTime($lastStatusReportTime)
  {
    $this->lastStatusReportTime = $lastStatusReportTime;
  }
  
  public function getLastStatusReportTime()
  {
    return $this->lastStatusReportTime;
  }
  
  public function setManagementMode($managementMode)
  {
    $this->managementMode = $managementMode;
  }
  
  public function getManagementMode()
  {
    return $this->managementMode;
  }
  
  public function setMemoryEvents($memoryEvents)
  {
    $this->memoryEvents = $memoryEvents;
  }
  
  public function getMemoryEvents()
  {
    return $this->memoryEvents;
  }
  
  public function setMemoryInfo(MemoryInfo $memoryInfo)
  {
    $this->memoryInfo = $memoryInfo;
  }
  
  public function getMemoryInfo()
  {
    return $this->memoryInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkInfo(NetworkInfo $networkInfo)
  {
    $this->networkInfo = $networkInfo;
  }
  
  public function getNetworkInfo()
  {
    return $this->networkInfo;
  }
  
  public function setNonComplianceDetails($nonComplianceDetails)
  {
    $this->nonComplianceDetails = $nonComplianceDetails;
  }
  
  public function getNonComplianceDetails()
  {
    return $this->nonComplianceDetails;
  }
  
  public function setOwnership($ownership)
  {
    $this->ownership = $ownership;
  }
  
  public function getOwnership()
  {
    return $this->ownership;
  }
  
  public function setPolicyCompliant($policyCompliant)
  {
    $this->policyCompliant = $policyCompliant;
  }
  
  public function getPolicyCompliant()
  {
    return $this->policyCompliant;
  }
  
  public function setPolicyName($policyName)
  {
    $this->policyName = $policyName;
  }
  
  public function getPolicyName()
  {
    return $this->policyName;
  }
  
  public function setPowerManagementEvents($powerManagementEvents)
  {
    $this->powerManagementEvents = $powerManagementEvents;
  }
  
  public function getPowerManagementEvents()
  {
    return $this->powerManagementEvents;
  }
  
  public function setPreviousDeviceNames($previousDeviceNames)
  {
    $this->previousDeviceNames = $previousDeviceNames;
  }
  
  public function getPreviousDeviceNames()
  {
    return $this->previousDeviceNames;
  }
  
  public function setSecurityPosture(SecurityPosture $securityPosture)
  {
    $this->securityPosture = $securityPosture;
  }
  
  public function getSecurityPosture()
  {
    return $this->securityPosture;
  }
  
  public function setSoftwareInfo(SoftwareInfo $softwareInfo)
  {
    $this->softwareInfo = $softwareInfo;
  }
  
  public function getSoftwareInfo()
  {
    return $this->softwareInfo;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSystemProperties($systemProperties)
  {
    $this->systemProperties = $systemProperties;
  }
  
  public function getSystemProperties()
  {
    return $this->systemProperties;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
}


class_alias(Device::class, 'Google_Service_AndroidManagement_Device');
