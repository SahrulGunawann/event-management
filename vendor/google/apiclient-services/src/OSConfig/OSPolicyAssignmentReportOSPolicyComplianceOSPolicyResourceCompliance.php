<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignmentReportOSPolicyComplianceOSPolicyResourceCompliance extends \Google\Collection
{
  protected $collection_key = 'configSteps';
  
  public $complianceState;
  
  public $complianceStateReason;
  protected $configStepsType = OSPolicyAssignmentReportOSPolicyComplianceOSPolicyResourceComplianceOSPolicyResourceConfigStep::class;
  protected $configStepsDataType = 'array';
  protected $execResourceOutputType = OSPolicyAssignmentReportOSPolicyComplianceOSPolicyResourceComplianceExecResourceOutput::class;
  protected $execResourceOutputDataType = '';
  
  public $osPolicyResourceId;

  
  public function setComplianceState($complianceState)
  {
    $this->complianceState = $complianceState;
  }
  
  public function getComplianceState()
  {
    return $this->complianceState;
  }
  
  public function setComplianceStateReason($complianceStateReason)
  {
    $this->complianceStateReason = $complianceStateReason;
  }
  
  public function getComplianceStateReason()
  {
    return $this->complianceStateReason;
  }
  
  public function setConfigSteps($configSteps)
  {
    $this->configSteps = $configSteps;
  }
  
  public function getConfigSteps()
  {
    return $this->configSteps;
  }
  
  public function setExecResourceOutput(OSPolicyAssignmentReportOSPolicyComplianceOSPolicyResourceComplianceExecResourceOutput $execResourceOutput)
  {
    $this->execResourceOutput = $execResourceOutput;
  }
  
  public function getExecResourceOutput()
  {
    return $this->execResourceOutput;
  }
  
  public function setOsPolicyResourceId($osPolicyResourceId)
  {
    $this->osPolicyResourceId = $osPolicyResourceId;
  }
  
  public function getOsPolicyResourceId()
  {
    return $this->osPolicyResourceId;
  }
}


class_alias(OSPolicyAssignmentReportOSPolicyComplianceOSPolicyResourceCompliance::class, 'Google_Service_OSConfig_OSPolicyAssignmentReportOSPolicyComplianceOSPolicyResourceCompliance');
