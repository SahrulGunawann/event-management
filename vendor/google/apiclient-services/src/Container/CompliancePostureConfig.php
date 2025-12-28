<?php


namespace Google\Service\Container;

class CompliancePostureConfig extends \Google\Collection
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_DISABLED = 'DISABLED';
  
  public const MODE_ENABLED = 'ENABLED';
  protected $collection_key = 'complianceStandards';
  protected $complianceStandardsType = ComplianceStandard::class;
  protected $complianceStandardsDataType = 'array';
  
  public $mode;

  
  public function setComplianceStandards($complianceStandards)
  {
    $this->complianceStandards = $complianceStandards;
  }
  
  public function getComplianceStandards()
  {
    return $this->complianceStandards;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(CompliancePostureConfig::class, 'Google_Service_Container_CompliancePostureConfig');
