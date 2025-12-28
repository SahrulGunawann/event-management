<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignmentReport extends \Google\Collection
{
  protected $collection_key = 'osPolicyCompliances';
  
  public $instance;
  
  public $lastRunId;
  
  public $name;
  
  public $osPolicyAssignment;
  protected $osPolicyCompliancesType = OSPolicyAssignmentReportOSPolicyCompliance::class;
  protected $osPolicyCompliancesDataType = 'array';
  
  public $updateTime;

  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setLastRunId($lastRunId)
  {
    $this->lastRunId = $lastRunId;
  }
  
  public function getLastRunId()
  {
    return $this->lastRunId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsPolicyAssignment($osPolicyAssignment)
  {
    $this->osPolicyAssignment = $osPolicyAssignment;
  }
  
  public function getOsPolicyAssignment()
  {
    return $this->osPolicyAssignment;
  }
  
  public function setOsPolicyCompliances($osPolicyCompliances)
  {
    $this->osPolicyCompliances = $osPolicyCompliances;
  }
  
  public function getOsPolicyCompliances()
  {
    return $this->osPolicyCompliances;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(OSPolicyAssignmentReport::class, 'Google_Service_OSConfig_OSPolicyAssignmentReport');
