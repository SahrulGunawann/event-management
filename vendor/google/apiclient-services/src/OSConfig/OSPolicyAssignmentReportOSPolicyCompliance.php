<?php


namespace Google\Service\OSConfig;

class OSPolicyAssignmentReportOSPolicyCompliance extends \Google\Collection
{
  protected $collection_key = 'osPolicyResourceCompliances';
  
  public $complianceState;
  
  public $complianceStateReason;
  
  public $osPolicyId;
  protected $osPolicyResourceCompliancesType = OSPolicyAssignmentReportOSPolicyComplianceOSPolicyResourceCompliance::class;
  protected $osPolicyResourceCompliancesDataType = 'array';

  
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
  
  public function setOsPolicyId($osPolicyId)
  {
    $this->osPolicyId = $osPolicyId;
  }
  
  public function getOsPolicyId()
  {
    return $this->osPolicyId;
  }
  
  public function setOsPolicyResourceCompliances($osPolicyResourceCompliances)
  {
    $this->osPolicyResourceCompliances = $osPolicyResourceCompliances;
  }
  
  public function getOsPolicyResourceCompliances()
  {
    return $this->osPolicyResourceCompliances;
  }
}


class_alias(OSPolicyAssignmentReportOSPolicyCompliance::class, 'Google_Service_OSConfig_OSPolicyAssignmentReportOSPolicyCompliance');
