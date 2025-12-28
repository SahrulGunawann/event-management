<?php


namespace Google\Service\VMMigrationService;

class VmUtilizationInfo extends \Google\Model
{
  protected $utilizationType = VmUtilizationMetrics::class;
  protected $utilizationDataType = '';
  
  public $vmId;
  protected $vmwareVmDetailsType = VmwareVmDetails::class;
  protected $vmwareVmDetailsDataType = '';

  
  public function setUtilization(VmUtilizationMetrics $utilization)
  {
    $this->utilization = $utilization;
  }
  
  public function getUtilization()
  {
    return $this->utilization;
  }
  
  public function setVmId($vmId)
  {
    $this->vmId = $vmId;
  }
  
  public function getVmId()
  {
    return $this->vmId;
  }
  
  public function setVmwareVmDetails(VmwareVmDetails $vmwareVmDetails)
  {
    $this->vmwareVmDetails = $vmwareVmDetails;
  }
  
  public function getVmwareVmDetails()
  {
    return $this->vmwareVmDetails;
  }
}


class_alias(VmUtilizationInfo::class, 'Google_Service_VMMigrationService_VmUtilizationInfo');
