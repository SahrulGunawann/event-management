<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ReportingDataPolicyData extends \Google\Collection
{
  
  public const SOURCE_POLICY_SOURCE_UNSPECIFIED = 'POLICY_SOURCE_UNSPECIFIED';
  
  public const SOURCE_MACHINE_PLATFORM = 'MACHINE_PLATFORM';
  
  public const SOURCE_USER_PLATFORM = 'USER_PLATFORM';
  
  public const SOURCE_MACHINE_LEVEL_USER_CLOUD = 'MACHINE_LEVEL_USER_CLOUD';
  
  public const SOURCE_USER_CLOUD = 'USER_CLOUD';
  
  public const SOURCE_MACHINE_MERGED = 'MACHINE_MERGED';
  protected $collection_key = 'conflicts';
  protected $conflictsType = GoogleChromeManagementVersionsV1ReportingDataConflictingPolicyData::class;
  protected $conflictsDataType = 'array';
  
  public $error;
  
  public $name;
  
  public $source;
  
  public $value;

  
  public function setConflicts($conflicts)
  {
    $this->conflicts = $conflicts;
  }
  
  public function getConflicts()
  {
    return $this->conflicts;
  }
  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleChromeManagementVersionsV1ReportingDataPolicyData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ReportingDataPolicyData');
