<?php


namespace Google\Service\AndroidManagement;

class Policy extends \Google\Collection
{
  
  public const APP_AUTO_UPDATE_POLICY_APP_AUTO_UPDATE_POLICY_UNSPECIFIED = 'APP_AUTO_UPDATE_POLICY_UNSPECIFIED';
  
  public const APP_AUTO_UPDATE_POLICY_CHOICE_TO_THE_USER = 'CHOICE_TO_THE_USER';
  
  public const APP_AUTO_UPDATE_POLICY_NEVER = 'NEVER';
  
  public const APP_AUTO_UPDATE_POLICY_WIFI_ONLY = 'WIFI_ONLY';
  
  public const APP_AUTO_UPDATE_POLICY_ALWAYS = 'ALWAYS';
  
  public const APP_FUNCTIONS_APP_FUNCTIONS_UNSPECIFIED = 'APP_FUNCTIONS_UNSPECIFIED';
  
  public const APP_FUNCTIONS_APP_FUNCTIONS_DISALLOWED = 'APP_FUNCTIONS_DISALLOWED';
  
  public const APP_FUNCTIONS_APP_FUNCTIONS_ALLOWED = 'APP_FUNCTIONS_ALLOWED';
  
  public const ASSIST_CONTENT_POLICY_ASSIST_CONTENT_POLICY_UNSPECIFIED = 'ASSIST_CONTENT_POLICY_UNSPECIFIED';
  
  public const ASSIST_CONTENT_POLICY_ASSIST_CONTENT_DISALLOWED = 'ASSIST_CONTENT_DISALLOWED';
  
  public const ASSIST_CONTENT_POLICY_ASSIST_CONTENT_ALLOWED = 'ASSIST_CONTENT_ALLOWED';
  
  public const AUTO_DATE_AND_TIME_ZONE_AUTO_DATE_AND_TIME_ZONE_UNSPECIFIED = 'AUTO_DATE_AND_TIME_ZONE_UNSPECIFIED';
  
  public const AUTO_DATE_AND_TIME_ZONE_AUTO_DATE_AND_TIME_ZONE_USER_CHOICE = 'AUTO_DATE_AND_TIME_ZONE_USER_CHOICE';
  
  public const AUTO_DATE_AND_TIME_ZONE_AUTO_DATE_AND_TIME_ZONE_ENFORCED = 'AUTO_DATE_AND_TIME_ZONE_ENFORCED';
  
  public const CAMERA_ACCESS_CAMERA_ACCESS_UNSPECIFIED = 'CAMERA_ACCESS_UNSPECIFIED';
  
  public const CAMERA_ACCESS_CAMERA_ACCESS_USER_CHOICE = 'CAMERA_ACCESS_USER_CHOICE';
  
  public const CAMERA_ACCESS_CAMERA_ACCESS_DISABLED = 'CAMERA_ACCESS_DISABLED';
  
  public const CAMERA_ACCESS_CAMERA_ACCESS_ENFORCED = 'CAMERA_ACCESS_ENFORCED';
  
  public const CREDENTIAL_PROVIDER_POLICY_DEFAULT_CREDENTIAL_PROVIDER_POLICY_DEFAULT_UNSPECIFIED = 'CREDENTIAL_PROVIDER_POLICY_DEFAULT_UNSPECIFIED';
  
  public const CREDENTIAL_PROVIDER_POLICY_DEFAULT_CREDENTIAL_PROVIDER_DEFAULT_DISALLOWED = 'CREDENTIAL_PROVIDER_DEFAULT_DISALLOWED';
  
  public const CREDENTIAL_PROVIDER_POLICY_DEFAULT_CREDENTIAL_PROVIDER_DEFAULT_DISALLOWED_EXCEPT_SYSTEM = 'CREDENTIAL_PROVIDER_DEFAULT_DISALLOWED_EXCEPT_SYSTEM';
  
  public const DEFAULT_PERMISSION_POLICY_PERMISSION_POLICY_UNSPECIFIED = 'PERMISSION_POLICY_UNSPECIFIED';
  
  public const DEFAULT_PERMISSION_POLICY_PROMPT = 'PROMPT';
  
  public const DEFAULT_PERMISSION_POLICY_GRANT = 'GRANT';
  
  public const DEFAULT_PERMISSION_POLICY_DENY = 'DENY';
  
  public const ENCRYPTION_POLICY_ENCRYPTION_POLICY_UNSPECIFIED = 'ENCRYPTION_POLICY_UNSPECIFIED';
  
  public const ENCRYPTION_POLICY_ENABLED_WITHOUT_PASSWORD = 'ENABLED_WITHOUT_PASSWORD';
  
  public const ENCRYPTION_POLICY_ENABLED_WITH_PASSWORD = 'ENABLED_WITH_PASSWORD';
  
  public const ENTERPRISE_DISPLAY_NAME_VISIBILITY_ENTERPRISE_DISPLAY_NAME_VISIBILITY_UNSPECIFIED = 'ENTERPRISE_DISPLAY_NAME_VISIBILITY_UNSPECIFIED';
  
  public const ENTERPRISE_DISPLAY_NAME_VISIBILITY_ENTERPRISE_DISPLAY_NAME_VISIBLE = 'ENTERPRISE_DISPLAY_NAME_VISIBLE';
  
  public const ENTERPRISE_DISPLAY_NAME_VISIBILITY_ENTERPRISE_DISPLAY_NAME_HIDDEN = 'ENTERPRISE_DISPLAY_NAME_HIDDEN';
  
  public const LOCATION_MODE_LOCATION_MODE_UNSPECIFIED = 'LOCATION_MODE_UNSPECIFIED';
  
  public const LOCATION_MODE_HIGH_ACCURACY = 'HIGH_ACCURACY';
  
  public const LOCATION_MODE_SENSORS_ONLY = 'SENSORS_ONLY';
  
  public const LOCATION_MODE_BATTERY_SAVING = 'BATTERY_SAVING';
  
  public const LOCATION_MODE_OFF = 'OFF';
  
  public const LOCATION_MODE_LOCATION_USER_CHOICE = 'LOCATION_USER_CHOICE';
  
  public const LOCATION_MODE_LOCATION_ENFORCED = 'LOCATION_ENFORCED';
  
  public const LOCATION_MODE_LOCATION_DISABLED = 'LOCATION_DISABLED';
  
  public const MICROPHONE_ACCESS_MICROPHONE_ACCESS_UNSPECIFIED = 'MICROPHONE_ACCESS_UNSPECIFIED';
  
  public const MICROPHONE_ACCESS_MICROPHONE_ACCESS_USER_CHOICE = 'MICROPHONE_ACCESS_USER_CHOICE';
  
  public const MICROPHONE_ACCESS_MICROPHONE_ACCESS_DISABLED = 'MICROPHONE_ACCESS_DISABLED';
  
  public const MICROPHONE_ACCESS_MICROPHONE_ACCESS_ENFORCED = 'MICROPHONE_ACCESS_ENFORCED';
  
  public const PLAY_STORE_MODE_PLAY_STORE_MODE_UNSPECIFIED = 'PLAY_STORE_MODE_UNSPECIFIED';
  
  public const PLAY_STORE_MODE_WHITELIST = 'WHITELIST';
  
  public const PLAY_STORE_MODE_BLACKLIST = 'BLACKLIST';
  
  public const PREFERENTIAL_NETWORK_SERVICE_PREFERENTIAL_NETWORK_SERVICE_UNSPECIFIED = 'PREFERENTIAL_NETWORK_SERVICE_UNSPECIFIED';
  
  public const PREFERENTIAL_NETWORK_SERVICE_PREFERENTIAL_NETWORK_SERVICE_DISABLED = 'PREFERENTIAL_NETWORK_SERVICE_DISABLED';
  
  public const PREFERENTIAL_NETWORK_SERVICE_PREFERENTIAL_NETWORK_SERVICE_ENABLED = 'PREFERENTIAL_NETWORK_SERVICE_ENABLED';
  
  public const PRINTING_POLICY_PRINTING_POLICY_UNSPECIFIED = 'PRINTING_POLICY_UNSPECIFIED';
  
  public const PRINTING_POLICY_PRINTING_DISALLOWED = 'PRINTING_DISALLOWED';
  
  public const PRINTING_POLICY_PRINTING_ALLOWED = 'PRINTING_ALLOWED';
  protected $collection_key = 'wipeDataFlags';
  
  public $accountTypesWithManagementDisabled;
  
  public $addUserDisabled;
  
  public $adjustVolumeDisabled;
  protected $advancedSecurityOverridesType = AdvancedSecurityOverrides::class;
  protected $advancedSecurityOverridesDataType = '';
  protected $alwaysOnVpnPackageType = AlwaysOnVpnPackage::class;
  protected $alwaysOnVpnPackageDataType = '';
  
  public $androidDevicePolicyTracks;
  
  public $appAutoUpdatePolicy;
  
  public $appFunctions;
  protected $applicationsType = ApplicationPolicy::class;
  protected $applicationsDataType = 'array';
  
  public $assistContentPolicy;
  
  public $autoDateAndTimeZone;
  
  public $autoTimeRequired;
  
  public $blockApplicationsEnabled;
  
  public $bluetoothConfigDisabled;
  
  public $bluetoothContactSharingDisabled;
  
  public $bluetoothDisabled;
  
  public $cameraAccess;
  
  public $cameraDisabled;
  
  public $cellBroadcastsConfigDisabled;
  protected $choosePrivateKeyRulesType = ChoosePrivateKeyRule::class;
  protected $choosePrivateKeyRulesDataType = 'array';
  protected $complianceRulesType = ComplianceRule::class;
  protected $complianceRulesDataType = 'array';
  
  public $createWindowsDisabled;
  
  public $credentialProviderPolicyDefault;
  
  public $credentialsConfigDisabled;
  protected $crossProfilePoliciesType = CrossProfilePolicies::class;
  protected $crossProfilePoliciesDataType = '';
  
  public $dataRoamingDisabled;
  
  public $debuggingFeaturesAllowed;
  protected $defaultApplicationSettingsType = DefaultApplicationSetting::class;
  protected $defaultApplicationSettingsDataType = 'array';
  
  public $defaultPermissionPolicy;
  protected $deviceConnectivityManagementType = DeviceConnectivityManagement::class;
  protected $deviceConnectivityManagementDataType = '';
  protected $deviceOwnerLockScreenInfoType = UserFacingMessage::class;
  protected $deviceOwnerLockScreenInfoDataType = '';
  protected $deviceRadioStateType = DeviceRadioState::class;
  protected $deviceRadioStateDataType = '';
  protected $displaySettingsType = DisplaySettings::class;
  protected $displaySettingsDataType = '';
  
  public $encryptionPolicy;
  
  public $ensureVerifyAppsEnabled;
  
  public $enterpriseDisplayNameVisibility;
  
  public $factoryResetDisabled;
  
  public $frpAdminEmails;
  
  public $funDisabled;
  
  public $installAppsDisabled;
  
  public $installUnknownSourcesAllowed;
  
  public $keyguardDisabled;
  
  public $keyguardDisabledFeatures;
  
  public $kioskCustomLauncherEnabled;
  protected $kioskCustomizationType = KioskCustomization::class;
  protected $kioskCustomizationDataType = '';
  
  public $locationMode;
  protected $longSupportMessageType = UserFacingMessage::class;
  protected $longSupportMessageDataType = '';
  
  public $maximumTimeToLock;
  
  public $microphoneAccess;
  
  public $minimumApiLevel;
  
  public $mobileNetworksConfigDisabled;
  
  public $modifyAccountsDisabled;
  
  public $mountPhysicalMediaDisabled;
  
  public $name;
  
  public $networkEscapeHatchEnabled;
  
  public $networkResetDisabled;
  protected $oncCertificateProvidersType = OncCertificateProvider::class;
  protected $oncCertificateProvidersDataType = 'array';
  
  public $openNetworkConfiguration;
  
  public $outgoingBeamDisabled;
  
  public $outgoingCallsDisabled;
  protected $passwordPoliciesType = PasswordRequirements::class;
  protected $passwordPoliciesDataType = 'array';
  protected $passwordRequirementsType = PasswordRequirements::class;
  protected $passwordRequirementsDataType = '';
  protected $permissionGrantsType = PermissionGrant::class;
  protected $permissionGrantsDataType = 'array';
  protected $permittedAccessibilityServicesType = PackageNameList::class;
  protected $permittedAccessibilityServicesDataType = '';
  protected $permittedInputMethodsType = PackageNameList::class;
  protected $permittedInputMethodsDataType = '';
  protected $persistentPreferredActivitiesType = PersistentPreferredActivity::class;
  protected $persistentPreferredActivitiesDataType = 'array';
  protected $personalUsagePoliciesType = PersonalUsagePolicies::class;
  protected $personalUsagePoliciesDataType = '';
  
  public $playStoreMode;
  protected $policyEnforcementRulesType = PolicyEnforcementRule::class;
  protected $policyEnforcementRulesDataType = 'array';
  
  public $preferentialNetworkService;
  
  public $printingPolicy;
  
  public $privateKeySelectionEnabled;
  protected $recommendedGlobalProxyType = ProxyInfo::class;
  protected $recommendedGlobalProxyDataType = '';
  
  public $removeUserDisabled;
  
  public $safeBootDisabled;
  
  public $screenCaptureDisabled;
  
  public $setUserIconDisabled;
  
  public $setWallpaperDisabled;
  protected $setupActionsType = SetupAction::class;
  protected $setupActionsDataType = 'array';
  
  public $shareLocationDisabled;
  protected $shortSupportMessageType = UserFacingMessage::class;
  protected $shortSupportMessageDataType = '';
  
  public $skipFirstUseHintsEnabled;
  
  public $smsDisabled;
  
  public $statusBarDisabled;
  protected $statusReportingSettingsType = StatusReportingSettings::class;
  protected $statusReportingSettingsDataType = '';
  
  public $stayOnPluggedModes;
  protected $systemUpdateType = SystemUpdate::class;
  protected $systemUpdateDataType = '';
  
  public $tetheringConfigDisabled;
  
  public $uninstallAppsDisabled;
  
  public $unmuteMicrophoneDisabled;
  protected $usageLogType = UsageLog::class;
  protected $usageLogDataType = '';
  
  public $usbFileTransferDisabled;
  
  public $usbMassStorageEnabled;
  
  public $version;
  
  public $vpnConfigDisabled;
  
  public $wifiConfigDisabled;
  
  public $wifiConfigsLockdownEnabled;
  
  public $wipeDataFlags;
  protected $workAccountSetupConfigType = WorkAccountSetupConfig::class;
  protected $workAccountSetupConfigDataType = '';

  
  public function setAccountTypesWithManagementDisabled($accountTypesWithManagementDisabled)
  {
    $this->accountTypesWithManagementDisabled = $accountTypesWithManagementDisabled;
  }
  
  public function getAccountTypesWithManagementDisabled()
  {
    return $this->accountTypesWithManagementDisabled;
  }
  
  public function setAddUserDisabled($addUserDisabled)
  {
    $this->addUserDisabled = $addUserDisabled;
  }
  
  public function getAddUserDisabled()
  {
    return $this->addUserDisabled;
  }
  
  public function setAdjustVolumeDisabled($adjustVolumeDisabled)
  {
    $this->adjustVolumeDisabled = $adjustVolumeDisabled;
  }
  
  public function getAdjustVolumeDisabled()
  {
    return $this->adjustVolumeDisabled;
  }
  
  public function setAdvancedSecurityOverrides(AdvancedSecurityOverrides $advancedSecurityOverrides)
  {
    $this->advancedSecurityOverrides = $advancedSecurityOverrides;
  }
  
  public function getAdvancedSecurityOverrides()
  {
    return $this->advancedSecurityOverrides;
  }
  
  public function setAlwaysOnVpnPackage(AlwaysOnVpnPackage $alwaysOnVpnPackage)
  {
    $this->alwaysOnVpnPackage = $alwaysOnVpnPackage;
  }
  
  public function getAlwaysOnVpnPackage()
  {
    return $this->alwaysOnVpnPackage;
  }
  
  public function setAndroidDevicePolicyTracks($androidDevicePolicyTracks)
  {
    $this->androidDevicePolicyTracks = $androidDevicePolicyTracks;
  }
  
  public function getAndroidDevicePolicyTracks()
  {
    return $this->androidDevicePolicyTracks;
  }
  
  public function setAppAutoUpdatePolicy($appAutoUpdatePolicy)
  {
    $this->appAutoUpdatePolicy = $appAutoUpdatePolicy;
  }
  
  public function getAppAutoUpdatePolicy()
  {
    return $this->appAutoUpdatePolicy;
  }
  
  public function setAppFunctions($appFunctions)
  {
    $this->appFunctions = $appFunctions;
  }
  
  public function getAppFunctions()
  {
    return $this->appFunctions;
  }
  
  public function setApplications($applications)
  {
    $this->applications = $applications;
  }
  
  public function getApplications()
  {
    return $this->applications;
  }
  
  public function setAssistContentPolicy($assistContentPolicy)
  {
    $this->assistContentPolicy = $assistContentPolicy;
  }
  
  public function getAssistContentPolicy()
  {
    return $this->assistContentPolicy;
  }
  
  public function setAutoDateAndTimeZone($autoDateAndTimeZone)
  {
    $this->autoDateAndTimeZone = $autoDateAndTimeZone;
  }
  
  public function getAutoDateAndTimeZone()
  {
    return $this->autoDateAndTimeZone;
  }
  
  public function setAutoTimeRequired($autoTimeRequired)
  {
    $this->autoTimeRequired = $autoTimeRequired;
  }
  
  public function getAutoTimeRequired()
  {
    return $this->autoTimeRequired;
  }
  
  public function setBlockApplicationsEnabled($blockApplicationsEnabled)
  {
    $this->blockApplicationsEnabled = $blockApplicationsEnabled;
  }
  
  public function getBlockApplicationsEnabled()
  {
    return $this->blockApplicationsEnabled;
  }
  
  public function setBluetoothConfigDisabled($bluetoothConfigDisabled)
  {
    $this->bluetoothConfigDisabled = $bluetoothConfigDisabled;
  }
  
  public function getBluetoothConfigDisabled()
  {
    return $this->bluetoothConfigDisabled;
  }
  
  public function setBluetoothContactSharingDisabled($bluetoothContactSharingDisabled)
  {
    $this->bluetoothContactSharingDisabled = $bluetoothContactSharingDisabled;
  }
  
  public function getBluetoothContactSharingDisabled()
  {
    return $this->bluetoothContactSharingDisabled;
  }
  
  public function setBluetoothDisabled($bluetoothDisabled)
  {
    $this->bluetoothDisabled = $bluetoothDisabled;
  }
  
  public function getBluetoothDisabled()
  {
    return $this->bluetoothDisabled;
  }
  
  public function setCameraAccess($cameraAccess)
  {
    $this->cameraAccess = $cameraAccess;
  }
  
  public function getCameraAccess()
  {
    return $this->cameraAccess;
  }
  
  public function setCameraDisabled($cameraDisabled)
  {
    $this->cameraDisabled = $cameraDisabled;
  }
  
  public function getCameraDisabled()
  {
    return $this->cameraDisabled;
  }
  
  public function setCellBroadcastsConfigDisabled($cellBroadcastsConfigDisabled)
  {
    $this->cellBroadcastsConfigDisabled = $cellBroadcastsConfigDisabled;
  }
  
  public function getCellBroadcastsConfigDisabled()
  {
    return $this->cellBroadcastsConfigDisabled;
  }
  
  public function setChoosePrivateKeyRules($choosePrivateKeyRules)
  {
    $this->choosePrivateKeyRules = $choosePrivateKeyRules;
  }
  
  public function getChoosePrivateKeyRules()
  {
    return $this->choosePrivateKeyRules;
  }
  
  public function setComplianceRules($complianceRules)
  {
    $this->complianceRules = $complianceRules;
  }
  
  public function getComplianceRules()
  {
    return $this->complianceRules;
  }
  
  public function setCreateWindowsDisabled($createWindowsDisabled)
  {
    $this->createWindowsDisabled = $createWindowsDisabled;
  }
  
  public function getCreateWindowsDisabled()
  {
    return $this->createWindowsDisabled;
  }
  
  public function setCredentialProviderPolicyDefault($credentialProviderPolicyDefault)
  {
    $this->credentialProviderPolicyDefault = $credentialProviderPolicyDefault;
  }
  
  public function getCredentialProviderPolicyDefault()
  {
    return $this->credentialProviderPolicyDefault;
  }
  
  public function setCredentialsConfigDisabled($credentialsConfigDisabled)
  {
    $this->credentialsConfigDisabled = $credentialsConfigDisabled;
  }
  
  public function getCredentialsConfigDisabled()
  {
    return $this->credentialsConfigDisabled;
  }
  
  public function setCrossProfilePolicies(CrossProfilePolicies $crossProfilePolicies)
  {
    $this->crossProfilePolicies = $crossProfilePolicies;
  }
  
  public function getCrossProfilePolicies()
  {
    return $this->crossProfilePolicies;
  }
  
  public function setDataRoamingDisabled($dataRoamingDisabled)
  {
    $this->dataRoamingDisabled = $dataRoamingDisabled;
  }
  
  public function getDataRoamingDisabled()
  {
    return $this->dataRoamingDisabled;
  }
  
  public function setDebuggingFeaturesAllowed($debuggingFeaturesAllowed)
  {
    $this->debuggingFeaturesAllowed = $debuggingFeaturesAllowed;
  }
  
  public function getDebuggingFeaturesAllowed()
  {
    return $this->debuggingFeaturesAllowed;
  }
  
  public function setDefaultApplicationSettings($defaultApplicationSettings)
  {
    $this->defaultApplicationSettings = $defaultApplicationSettings;
  }
  
  public function getDefaultApplicationSettings()
  {
    return $this->defaultApplicationSettings;
  }
  
  public function setDefaultPermissionPolicy($defaultPermissionPolicy)
  {
    $this->defaultPermissionPolicy = $defaultPermissionPolicy;
  }
  
  public function getDefaultPermissionPolicy()
  {
    return $this->defaultPermissionPolicy;
  }
  
  public function setDeviceConnectivityManagement(DeviceConnectivityManagement $deviceConnectivityManagement)
  {
    $this->deviceConnectivityManagement = $deviceConnectivityManagement;
  }
  
  public function getDeviceConnectivityManagement()
  {
    return $this->deviceConnectivityManagement;
  }
  
  public function setDeviceOwnerLockScreenInfo(UserFacingMessage $deviceOwnerLockScreenInfo)
  {
    $this->deviceOwnerLockScreenInfo = $deviceOwnerLockScreenInfo;
  }
  
  public function getDeviceOwnerLockScreenInfo()
  {
    return $this->deviceOwnerLockScreenInfo;
  }
  
  public function setDeviceRadioState(DeviceRadioState $deviceRadioState)
  {
    $this->deviceRadioState = $deviceRadioState;
  }
  
  public function getDeviceRadioState()
  {
    return $this->deviceRadioState;
  }
  
  public function setDisplaySettings(DisplaySettings $displaySettings)
  {
    $this->displaySettings = $displaySettings;
  }
  
  public function getDisplaySettings()
  {
    return $this->displaySettings;
  }
  
  public function setEncryptionPolicy($encryptionPolicy)
  {
    $this->encryptionPolicy = $encryptionPolicy;
  }
  
  public function getEncryptionPolicy()
  {
    return $this->encryptionPolicy;
  }
  
  public function setEnsureVerifyAppsEnabled($ensureVerifyAppsEnabled)
  {
    $this->ensureVerifyAppsEnabled = $ensureVerifyAppsEnabled;
  }
  
  public function getEnsureVerifyAppsEnabled()
  {
    return $this->ensureVerifyAppsEnabled;
  }
  
  public function setEnterpriseDisplayNameVisibility($enterpriseDisplayNameVisibility)
  {
    $this->enterpriseDisplayNameVisibility = $enterpriseDisplayNameVisibility;
  }
  
  public function getEnterpriseDisplayNameVisibility()
  {
    return $this->enterpriseDisplayNameVisibility;
  }
  
  public function setFactoryResetDisabled($factoryResetDisabled)
  {
    $this->factoryResetDisabled = $factoryResetDisabled;
  }
  
  public function getFactoryResetDisabled()
  {
    return $this->factoryResetDisabled;
  }
  
  public function setFrpAdminEmails($frpAdminEmails)
  {
    $this->frpAdminEmails = $frpAdminEmails;
  }
  
  public function getFrpAdminEmails()
  {
    return $this->frpAdminEmails;
  }
  
  public function setFunDisabled($funDisabled)
  {
    $this->funDisabled = $funDisabled;
  }
  
  public function getFunDisabled()
  {
    return $this->funDisabled;
  }
  
  public function setInstallAppsDisabled($installAppsDisabled)
  {
    $this->installAppsDisabled = $installAppsDisabled;
  }
  
  public function getInstallAppsDisabled()
  {
    return $this->installAppsDisabled;
  }
  
  public function setInstallUnknownSourcesAllowed($installUnknownSourcesAllowed)
  {
    $this->installUnknownSourcesAllowed = $installUnknownSourcesAllowed;
  }
  
  public function getInstallUnknownSourcesAllowed()
  {
    return $this->installUnknownSourcesAllowed;
  }
  
  public function setKeyguardDisabled($keyguardDisabled)
  {
    $this->keyguardDisabled = $keyguardDisabled;
  }
  
  public function getKeyguardDisabled()
  {
    return $this->keyguardDisabled;
  }
  
  public function setKeyguardDisabledFeatures($keyguardDisabledFeatures)
  {
    $this->keyguardDisabledFeatures = $keyguardDisabledFeatures;
  }
  
  public function getKeyguardDisabledFeatures()
  {
    return $this->keyguardDisabledFeatures;
  }
  
  public function setKioskCustomLauncherEnabled($kioskCustomLauncherEnabled)
  {
    $this->kioskCustomLauncherEnabled = $kioskCustomLauncherEnabled;
  }
  
  public function getKioskCustomLauncherEnabled()
  {
    return $this->kioskCustomLauncherEnabled;
  }
  
  public function setKioskCustomization(KioskCustomization $kioskCustomization)
  {
    $this->kioskCustomization = $kioskCustomization;
  }
  
  public function getKioskCustomization()
  {
    return $this->kioskCustomization;
  }
  
  public function setLocationMode($locationMode)
  {
    $this->locationMode = $locationMode;
  }
  
  public function getLocationMode()
  {
    return $this->locationMode;
  }
  
  public function setLongSupportMessage(UserFacingMessage $longSupportMessage)
  {
    $this->longSupportMessage = $longSupportMessage;
  }
  
  public function getLongSupportMessage()
  {
    return $this->longSupportMessage;
  }
  
  public function setMaximumTimeToLock($maximumTimeToLock)
  {
    $this->maximumTimeToLock = $maximumTimeToLock;
  }
  
  public function getMaximumTimeToLock()
  {
    return $this->maximumTimeToLock;
  }
  
  public function setMicrophoneAccess($microphoneAccess)
  {
    $this->microphoneAccess = $microphoneAccess;
  }
  
  public function getMicrophoneAccess()
  {
    return $this->microphoneAccess;
  }
  
  public function setMinimumApiLevel($minimumApiLevel)
  {
    $this->minimumApiLevel = $minimumApiLevel;
  }
  
  public function getMinimumApiLevel()
  {
    return $this->minimumApiLevel;
  }
  
  public function setMobileNetworksConfigDisabled($mobileNetworksConfigDisabled)
  {
    $this->mobileNetworksConfigDisabled = $mobileNetworksConfigDisabled;
  }
  
  public function getMobileNetworksConfigDisabled()
  {
    return $this->mobileNetworksConfigDisabled;
  }
  
  public function setModifyAccountsDisabled($modifyAccountsDisabled)
  {
    $this->modifyAccountsDisabled = $modifyAccountsDisabled;
  }
  
  public function getModifyAccountsDisabled()
  {
    return $this->modifyAccountsDisabled;
  }
  
  public function setMountPhysicalMediaDisabled($mountPhysicalMediaDisabled)
  {
    $this->mountPhysicalMediaDisabled = $mountPhysicalMediaDisabled;
  }
  
  public function getMountPhysicalMediaDisabled()
  {
    return $this->mountPhysicalMediaDisabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkEscapeHatchEnabled($networkEscapeHatchEnabled)
  {
    $this->networkEscapeHatchEnabled = $networkEscapeHatchEnabled;
  }
  
  public function getNetworkEscapeHatchEnabled()
  {
    return $this->networkEscapeHatchEnabled;
  }
  
  public function setNetworkResetDisabled($networkResetDisabled)
  {
    $this->networkResetDisabled = $networkResetDisabled;
  }
  
  public function getNetworkResetDisabled()
  {
    return $this->networkResetDisabled;
  }
  
  public function setOncCertificateProviders($oncCertificateProviders)
  {
    $this->oncCertificateProviders = $oncCertificateProviders;
  }
  
  public function getOncCertificateProviders()
  {
    return $this->oncCertificateProviders;
  }
  
  public function setOpenNetworkConfiguration($openNetworkConfiguration)
  {
    $this->openNetworkConfiguration = $openNetworkConfiguration;
  }
  
  public function getOpenNetworkConfiguration()
  {
    return $this->openNetworkConfiguration;
  }
  
  public function setOutgoingBeamDisabled($outgoingBeamDisabled)
  {
    $this->outgoingBeamDisabled = $outgoingBeamDisabled;
  }
  
  public function getOutgoingBeamDisabled()
  {
    return $this->outgoingBeamDisabled;
  }
  
  public function setOutgoingCallsDisabled($outgoingCallsDisabled)
  {
    $this->outgoingCallsDisabled = $outgoingCallsDisabled;
  }
  
  public function getOutgoingCallsDisabled()
  {
    return $this->outgoingCallsDisabled;
  }
  
  public function setPasswordPolicies($passwordPolicies)
  {
    $this->passwordPolicies = $passwordPolicies;
  }
  
  public function getPasswordPolicies()
  {
    return $this->passwordPolicies;
  }
  
  public function setPasswordRequirements(PasswordRequirements $passwordRequirements)
  {
    $this->passwordRequirements = $passwordRequirements;
  }
  
  public function getPasswordRequirements()
  {
    return $this->passwordRequirements;
  }
  
  public function setPermissionGrants($permissionGrants)
  {
    $this->permissionGrants = $permissionGrants;
  }
  
  public function getPermissionGrants()
  {
    return $this->permissionGrants;
  }
  
  public function setPermittedAccessibilityServices(PackageNameList $permittedAccessibilityServices)
  {
    $this->permittedAccessibilityServices = $permittedAccessibilityServices;
  }
  
  public function getPermittedAccessibilityServices()
  {
    return $this->permittedAccessibilityServices;
  }
  
  public function setPermittedInputMethods(PackageNameList $permittedInputMethods)
  {
    $this->permittedInputMethods = $permittedInputMethods;
  }
  
  public function getPermittedInputMethods()
  {
    return $this->permittedInputMethods;
  }
  
  public function setPersistentPreferredActivities($persistentPreferredActivities)
  {
    $this->persistentPreferredActivities = $persistentPreferredActivities;
  }
  
  public function getPersistentPreferredActivities()
  {
    return $this->persistentPreferredActivities;
  }
  
  public function setPersonalUsagePolicies(PersonalUsagePolicies $personalUsagePolicies)
  {
    $this->personalUsagePolicies = $personalUsagePolicies;
  }
  
  public function getPersonalUsagePolicies()
  {
    return $this->personalUsagePolicies;
  }
  
  public function setPlayStoreMode($playStoreMode)
  {
    $this->playStoreMode = $playStoreMode;
  }
  
  public function getPlayStoreMode()
  {
    return $this->playStoreMode;
  }
  
  public function setPolicyEnforcementRules($policyEnforcementRules)
  {
    $this->policyEnforcementRules = $policyEnforcementRules;
  }
  
  public function getPolicyEnforcementRules()
  {
    return $this->policyEnforcementRules;
  }
  
  public function setPreferentialNetworkService($preferentialNetworkService)
  {
    $this->preferentialNetworkService = $preferentialNetworkService;
  }
  
  public function getPreferentialNetworkService()
  {
    return $this->preferentialNetworkService;
  }
  
  public function setPrintingPolicy($printingPolicy)
  {
    $this->printingPolicy = $printingPolicy;
  }
  
  public function getPrintingPolicy()
  {
    return $this->printingPolicy;
  }
  
  public function setPrivateKeySelectionEnabled($privateKeySelectionEnabled)
  {
    $this->privateKeySelectionEnabled = $privateKeySelectionEnabled;
  }
  
  public function getPrivateKeySelectionEnabled()
  {
    return $this->privateKeySelectionEnabled;
  }
  
  public function setRecommendedGlobalProxy(ProxyInfo $recommendedGlobalProxy)
  {
    $this->recommendedGlobalProxy = $recommendedGlobalProxy;
  }
  
  public function getRecommendedGlobalProxy()
  {
    return $this->recommendedGlobalProxy;
  }
  
  public function setRemoveUserDisabled($removeUserDisabled)
  {
    $this->removeUserDisabled = $removeUserDisabled;
  }
  
  public function getRemoveUserDisabled()
  {
    return $this->removeUserDisabled;
  }
  
  public function setSafeBootDisabled($safeBootDisabled)
  {
    $this->safeBootDisabled = $safeBootDisabled;
  }
  
  public function getSafeBootDisabled()
  {
    return $this->safeBootDisabled;
  }
  
  public function setScreenCaptureDisabled($screenCaptureDisabled)
  {
    $this->screenCaptureDisabled = $screenCaptureDisabled;
  }
  
  public function getScreenCaptureDisabled()
  {
    return $this->screenCaptureDisabled;
  }
  
  public function setSetUserIconDisabled($setUserIconDisabled)
  {
    $this->setUserIconDisabled = $setUserIconDisabled;
  }
  
  public function getSetUserIconDisabled()
  {
    return $this->setUserIconDisabled;
  }
  
  public function setSetWallpaperDisabled($setWallpaperDisabled)
  {
    $this->setWallpaperDisabled = $setWallpaperDisabled;
  }
  
  public function getSetWallpaperDisabled()
  {
    return $this->setWallpaperDisabled;
  }
  
  public function setSetupActions($setupActions)
  {
    $this->setupActions = $setupActions;
  }
  
  public function getSetupActions()
  {
    return $this->setupActions;
  }
  
  public function setShareLocationDisabled($shareLocationDisabled)
  {
    $this->shareLocationDisabled = $shareLocationDisabled;
  }
  
  public function getShareLocationDisabled()
  {
    return $this->shareLocationDisabled;
  }
  
  public function setShortSupportMessage(UserFacingMessage $shortSupportMessage)
  {
    $this->shortSupportMessage = $shortSupportMessage;
  }
  
  public function getShortSupportMessage()
  {
    return $this->shortSupportMessage;
  }
  
  public function setSkipFirstUseHintsEnabled($skipFirstUseHintsEnabled)
  {
    $this->skipFirstUseHintsEnabled = $skipFirstUseHintsEnabled;
  }
  
  public function getSkipFirstUseHintsEnabled()
  {
    return $this->skipFirstUseHintsEnabled;
  }
  
  public function setSmsDisabled($smsDisabled)
  {
    $this->smsDisabled = $smsDisabled;
  }
  
  public function getSmsDisabled()
  {
    return $this->smsDisabled;
  }
  
  public function setStatusBarDisabled($statusBarDisabled)
  {
    $this->statusBarDisabled = $statusBarDisabled;
  }
  
  public function getStatusBarDisabled()
  {
    return $this->statusBarDisabled;
  }
  
  public function setStatusReportingSettings(StatusReportingSettings $statusReportingSettings)
  {
    $this->statusReportingSettings = $statusReportingSettings;
  }
  
  public function getStatusReportingSettings()
  {
    return $this->statusReportingSettings;
  }
  
  public function setStayOnPluggedModes($stayOnPluggedModes)
  {
    $this->stayOnPluggedModes = $stayOnPluggedModes;
  }
  
  public function getStayOnPluggedModes()
  {
    return $this->stayOnPluggedModes;
  }
  
  public function setSystemUpdate(SystemUpdate $systemUpdate)
  {
    $this->systemUpdate = $systemUpdate;
  }
  
  public function getSystemUpdate()
  {
    return $this->systemUpdate;
  }
  
  public function setTetheringConfigDisabled($tetheringConfigDisabled)
  {
    $this->tetheringConfigDisabled = $tetheringConfigDisabled;
  }
  
  public function getTetheringConfigDisabled()
  {
    return $this->tetheringConfigDisabled;
  }
  
  public function setUninstallAppsDisabled($uninstallAppsDisabled)
  {
    $this->uninstallAppsDisabled = $uninstallAppsDisabled;
  }
  
  public function getUninstallAppsDisabled()
  {
    return $this->uninstallAppsDisabled;
  }
  
  public function setUnmuteMicrophoneDisabled($unmuteMicrophoneDisabled)
  {
    $this->unmuteMicrophoneDisabled = $unmuteMicrophoneDisabled;
  }
  
  public function getUnmuteMicrophoneDisabled()
  {
    return $this->unmuteMicrophoneDisabled;
  }
  
  public function setUsageLog(UsageLog $usageLog)
  {
    $this->usageLog = $usageLog;
  }
  
  public function getUsageLog()
  {
    return $this->usageLog;
  }
  
  public function setUsbFileTransferDisabled($usbFileTransferDisabled)
  {
    $this->usbFileTransferDisabled = $usbFileTransferDisabled;
  }
  
  public function getUsbFileTransferDisabled()
  {
    return $this->usbFileTransferDisabled;
  }
  
  public function setUsbMassStorageEnabled($usbMassStorageEnabled)
  {
    $this->usbMassStorageEnabled = $usbMassStorageEnabled;
  }
  
  public function getUsbMassStorageEnabled()
  {
    return $this->usbMassStorageEnabled;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setVpnConfigDisabled($vpnConfigDisabled)
  {
    $this->vpnConfigDisabled = $vpnConfigDisabled;
  }
  
  public function getVpnConfigDisabled()
  {
    return $this->vpnConfigDisabled;
  }
  
  public function setWifiConfigDisabled($wifiConfigDisabled)
  {
    $this->wifiConfigDisabled = $wifiConfigDisabled;
  }
  
  public function getWifiConfigDisabled()
  {
    return $this->wifiConfigDisabled;
  }
  
  public function setWifiConfigsLockdownEnabled($wifiConfigsLockdownEnabled)
  {
    $this->wifiConfigsLockdownEnabled = $wifiConfigsLockdownEnabled;
  }
  
  public function getWifiConfigsLockdownEnabled()
  {
    return $this->wifiConfigsLockdownEnabled;
  }
  
  public function setWipeDataFlags($wipeDataFlags)
  {
    $this->wipeDataFlags = $wipeDataFlags;
  }
  
  public function getWipeDataFlags()
  {
    return $this->wipeDataFlags;
  }
  
  public function setWorkAccountSetupConfig(WorkAccountSetupConfig $workAccountSetupConfig)
  {
    $this->workAccountSetupConfig = $workAccountSetupConfig;
  }
  
  public function getWorkAccountSetupConfig()
  {
    return $this->workAccountSetupConfig;
  }
}


class_alias(Policy::class, 'Google_Service_AndroidManagement_Policy');
