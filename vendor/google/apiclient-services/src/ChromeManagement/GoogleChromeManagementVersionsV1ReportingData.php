<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ReportingData extends \Google\Collection
{
  protected $collection_key = 'policyData';
  
  public $browserExecutablePath;
  protected $extensionDataType = GoogleChromeManagementVersionsV1ReportingDataExtensionData::class;
  protected $extensionDataDataType = 'array';
  protected $extensionPolicyDataType = GoogleChromeManagementVersionsV1ReportingDataExtensionPolicyData::class;
  protected $extensionPolicyDataDataType = 'array';
  
  public $installedBrowserVersion;
  protected $policyDataType = GoogleChromeManagementVersionsV1ReportingDataPolicyData::class;
  protected $policyDataDataType = 'array';
  
  public $profilePath;

  
  public function setBrowserExecutablePath($browserExecutablePath)
  {
    $this->browserExecutablePath = $browserExecutablePath;
  }
  
  public function getBrowserExecutablePath()
  {
    return $this->browserExecutablePath;
  }
  
  public function setExtensionData($extensionData)
  {
    $this->extensionData = $extensionData;
  }
  
  public function getExtensionData()
  {
    return $this->extensionData;
  }
  
  public function setExtensionPolicyData($extensionPolicyData)
  {
    $this->extensionPolicyData = $extensionPolicyData;
  }
  
  public function getExtensionPolicyData()
  {
    return $this->extensionPolicyData;
  }
  
  public function setInstalledBrowserVersion($installedBrowserVersion)
  {
    $this->installedBrowserVersion = $installedBrowserVersion;
  }
  
  public function getInstalledBrowserVersion()
  {
    return $this->installedBrowserVersion;
  }
  
  public function setPolicyData($policyData)
  {
    $this->policyData = $policyData;
  }
  
  public function getPolicyData()
  {
    return $this->policyData;
  }
  
  public function setProfilePath($profilePath)
  {
    $this->profilePath = $profilePath;
  }
  
  public function getProfilePath()
  {
    return $this->profilePath;
  }
}


class_alias(GoogleChromeManagementVersionsV1ReportingData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ReportingData');
