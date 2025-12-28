<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ReportingDataConflictingPolicyData extends \Google\Model
{
  
  public const SOURCE_POLICY_SOURCE_UNSPECIFIED = 'POLICY_SOURCE_UNSPECIFIED';
  
  public const SOURCE_MACHINE_PLATFORM = 'MACHINE_PLATFORM';
  
  public const SOURCE_USER_PLATFORM = 'USER_PLATFORM';
  
  public const SOURCE_MACHINE_LEVEL_USER_CLOUD = 'MACHINE_LEVEL_USER_CLOUD';
  
  public const SOURCE_USER_CLOUD = 'USER_CLOUD';
  
  public const SOURCE_MACHINE_MERGED = 'MACHINE_MERGED';
  
  public $source;

  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(GoogleChromeManagementVersionsV1ReportingDataConflictingPolicyData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ReportingDataConflictingPolicyData');
