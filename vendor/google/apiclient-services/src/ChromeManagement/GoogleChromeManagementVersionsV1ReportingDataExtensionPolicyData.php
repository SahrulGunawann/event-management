<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ReportingDataExtensionPolicyData extends \Google\Collection
{
  protected $collection_key = 'policyData';
  
  public $extensionId;
  
  public $extensionName;
  protected $policyDataType = GoogleChromeManagementVersionsV1ReportingDataPolicyData::class;
  protected $policyDataDataType = 'array';

  
  public function setExtensionId($extensionId)
  {
    $this->extensionId = $extensionId;
  }
  
  public function getExtensionId()
  {
    return $this->extensionId;
  }
  
  public function setExtensionName($extensionName)
  {
    $this->extensionName = $extensionName;
  }
  
  public function getExtensionName()
  {
    return $this->extensionName;
  }
  
  public function setPolicyData($policyData)
  {
    $this->policyData = $policyData;
  }
  
  public function getPolicyData()
  {
    return $this->policyData;
  }
}


class_alias(GoogleChromeManagementVersionsV1ReportingDataExtensionPolicyData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ReportingDataExtensionPolicyData');
