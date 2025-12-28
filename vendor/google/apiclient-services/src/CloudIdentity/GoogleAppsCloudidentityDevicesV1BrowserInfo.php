<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1BrowserInfo extends \Google\Model
{
  
  public const BROWSER_MANAGEMENT_STATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const BROWSER_MANAGEMENT_STATE_UNMANAGED = 'UNMANAGED';
  
  public const BROWSER_MANAGEMENT_STATE_MANAGED_BY_OTHER_DOMAIN = 'MANAGED_BY_OTHER_DOMAIN';
  
  public const BROWSER_MANAGEMENT_STATE_PROFILE_MANAGED = 'PROFILE_MANAGED';
  
  public const BROWSER_MANAGEMENT_STATE_BROWSER_MANAGED = 'BROWSER_MANAGED';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PASSWORD_PROTECTION_TRIGGER_UNSPECIFIED = 'PASSWORD_PROTECTION_TRIGGER_UNSPECIFIED';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PROTECTION_OFF = 'PROTECTION_OFF';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PASSWORD_REUSE = 'PASSWORD_REUSE';
  
  public const PASSWORD_PROTECTION_WARNING_TRIGGER_PHISHING_REUSE = 'PHISHING_REUSE';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_SAFE_BROWSING_LEVEL_UNSPECIFIED = 'SAFE_BROWSING_LEVEL_UNSPECIFIED';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_DISABLED = 'DISABLED';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_STANDARD = 'STANDARD';
  
  public const SAFE_BROWSING_PROTECTION_LEVEL_ENHANCED = 'ENHANCED';
  
  public $browserManagementState;
  
  public $browserVersion;
  
  public $isBuiltInDnsClientEnabled;
  
  public $isBulkDataEntryAnalysisEnabled;
  
  public $isChromeCleanupEnabled;
  
  public $isChromeRemoteDesktopAppBlocked;
  
  public $isFileDownloadAnalysisEnabled;
  
  public $isFileUploadAnalysisEnabled;
  
  public $isRealtimeUrlCheckEnabled;
  
  public $isSecurityEventAnalysisEnabled;
  
  public $isSiteIsolationEnabled;
  
  public $isThirdPartyBlockingEnabled;
  
  public $passwordProtectionWarningTrigger;
  
  public $safeBrowsingProtectionLevel;

  
  public function setBrowserManagementState($browserManagementState)
  {
    $this->browserManagementState = $browserManagementState;
  }
  
  public function getBrowserManagementState()
  {
    return $this->browserManagementState;
  }
  
  public function setBrowserVersion($browserVersion)
  {
    $this->browserVersion = $browserVersion;
  }
  
  public function getBrowserVersion()
  {
    return $this->browserVersion;
  }
  
  public function setIsBuiltInDnsClientEnabled($isBuiltInDnsClientEnabled)
  {
    $this->isBuiltInDnsClientEnabled = $isBuiltInDnsClientEnabled;
  }
  
  public function getIsBuiltInDnsClientEnabled()
  {
    return $this->isBuiltInDnsClientEnabled;
  }
  
  public function setIsBulkDataEntryAnalysisEnabled($isBulkDataEntryAnalysisEnabled)
  {
    $this->isBulkDataEntryAnalysisEnabled = $isBulkDataEntryAnalysisEnabled;
  }
  
  public function getIsBulkDataEntryAnalysisEnabled()
  {
    return $this->isBulkDataEntryAnalysisEnabled;
  }
  
  public function setIsChromeCleanupEnabled($isChromeCleanupEnabled)
  {
    $this->isChromeCleanupEnabled = $isChromeCleanupEnabled;
  }
  
  public function getIsChromeCleanupEnabled()
  {
    return $this->isChromeCleanupEnabled;
  }
  
  public function setIsChromeRemoteDesktopAppBlocked($isChromeRemoteDesktopAppBlocked)
  {
    $this->isChromeRemoteDesktopAppBlocked = $isChromeRemoteDesktopAppBlocked;
  }
  
  public function getIsChromeRemoteDesktopAppBlocked()
  {
    return $this->isChromeRemoteDesktopAppBlocked;
  }
  
  public function setIsFileDownloadAnalysisEnabled($isFileDownloadAnalysisEnabled)
  {
    $this->isFileDownloadAnalysisEnabled = $isFileDownloadAnalysisEnabled;
  }
  
  public function getIsFileDownloadAnalysisEnabled()
  {
    return $this->isFileDownloadAnalysisEnabled;
  }
  
  public function setIsFileUploadAnalysisEnabled($isFileUploadAnalysisEnabled)
  {
    $this->isFileUploadAnalysisEnabled = $isFileUploadAnalysisEnabled;
  }
  
  public function getIsFileUploadAnalysisEnabled()
  {
    return $this->isFileUploadAnalysisEnabled;
  }
  
  public function setIsRealtimeUrlCheckEnabled($isRealtimeUrlCheckEnabled)
  {
    $this->isRealtimeUrlCheckEnabled = $isRealtimeUrlCheckEnabled;
  }
  
  public function getIsRealtimeUrlCheckEnabled()
  {
    return $this->isRealtimeUrlCheckEnabled;
  }
  
  public function setIsSecurityEventAnalysisEnabled($isSecurityEventAnalysisEnabled)
  {
    $this->isSecurityEventAnalysisEnabled = $isSecurityEventAnalysisEnabled;
  }
  
  public function getIsSecurityEventAnalysisEnabled()
  {
    return $this->isSecurityEventAnalysisEnabled;
  }
  
  public function setIsSiteIsolationEnabled($isSiteIsolationEnabled)
  {
    $this->isSiteIsolationEnabled = $isSiteIsolationEnabled;
  }
  
  public function getIsSiteIsolationEnabled()
  {
    return $this->isSiteIsolationEnabled;
  }
  
  public function setIsThirdPartyBlockingEnabled($isThirdPartyBlockingEnabled)
  {
    $this->isThirdPartyBlockingEnabled = $isThirdPartyBlockingEnabled;
  }
  
  public function getIsThirdPartyBlockingEnabled()
  {
    return $this->isThirdPartyBlockingEnabled;
  }
  
  public function setPasswordProtectionWarningTrigger($passwordProtectionWarningTrigger)
  {
    $this->passwordProtectionWarningTrigger = $passwordProtectionWarningTrigger;
  }
  
  public function getPasswordProtectionWarningTrigger()
  {
    return $this->passwordProtectionWarningTrigger;
  }
  
  public function setSafeBrowsingProtectionLevel($safeBrowsingProtectionLevel)
  {
    $this->safeBrowsingProtectionLevel = $safeBrowsingProtectionLevel;
  }
  
  public function getSafeBrowsingProtectionLevel()
  {
    return $this->safeBrowsingProtectionLevel;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1BrowserInfo::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1BrowserInfo');
