<?php


namespace Google\Service\MigrationCenterAPI;

class ReportSummaryGroupPreferenceSetFinding extends \Google\Model
{
  protected $computeEngineFindingType = ReportSummaryComputeEngineFinding::class;
  protected $computeEngineFindingDataType = '';
  
  public $description;
  
  public $displayName;
  protected $machinePreferencesType = VirtualMachinePreferences::class;
  protected $machinePreferencesDataType = '';
  protected $monthlyCostComputeType = Money::class;
  protected $monthlyCostComputeDataType = '';
  protected $monthlyCostNetworkEgressType = Money::class;
  protected $monthlyCostNetworkEgressDataType = '';
  protected $monthlyCostOsLicenseType = Money::class;
  protected $monthlyCostOsLicenseDataType = '';
  protected $monthlyCostOtherType = Money::class;
  protected $monthlyCostOtherDataType = '';
  protected $monthlyCostStorageType = Money::class;
  protected $monthlyCostStorageDataType = '';
  protected $monthlyCostTotalType = Money::class;
  protected $monthlyCostTotalDataType = '';
  protected $soleTenantFindingType = ReportSummarySoleTenantFinding::class;
  protected $soleTenantFindingDataType = '';
  protected $vmwareEngineFindingType = ReportSummaryVmwareEngineFinding::class;
  protected $vmwareEngineFindingDataType = '';

  
  public function setComputeEngineFinding(ReportSummaryComputeEngineFinding $computeEngineFinding)
  {
    $this->computeEngineFinding = $computeEngineFinding;
  }
  
  public function getComputeEngineFinding()
  {
    return $this->computeEngineFinding;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMachinePreferences(VirtualMachinePreferences $machinePreferences)
  {
    $this->machinePreferences = $machinePreferences;
  }
  
  public function getMachinePreferences()
  {
    return $this->machinePreferences;
  }
  
  public function setMonthlyCostCompute(Money $monthlyCostCompute)
  {
    $this->monthlyCostCompute = $monthlyCostCompute;
  }
  
  public function getMonthlyCostCompute()
  {
    return $this->monthlyCostCompute;
  }
  
  public function setMonthlyCostNetworkEgress(Money $monthlyCostNetworkEgress)
  {
    $this->monthlyCostNetworkEgress = $monthlyCostNetworkEgress;
  }
  
  public function getMonthlyCostNetworkEgress()
  {
    return $this->monthlyCostNetworkEgress;
  }
  
  public function setMonthlyCostOsLicense(Money $monthlyCostOsLicense)
  {
    $this->monthlyCostOsLicense = $monthlyCostOsLicense;
  }
  
  public function getMonthlyCostOsLicense()
  {
    return $this->monthlyCostOsLicense;
  }
  
  public function setMonthlyCostOther(Money $monthlyCostOther)
  {
    $this->monthlyCostOther = $monthlyCostOther;
  }
  
  public function getMonthlyCostOther()
  {
    return $this->monthlyCostOther;
  }
  
  public function setMonthlyCostStorage(Money $monthlyCostStorage)
  {
    $this->monthlyCostStorage = $monthlyCostStorage;
  }
  
  public function getMonthlyCostStorage()
  {
    return $this->monthlyCostStorage;
  }
  
  public function setMonthlyCostTotal(Money $monthlyCostTotal)
  {
    $this->monthlyCostTotal = $monthlyCostTotal;
  }
  
  public function getMonthlyCostTotal()
  {
    return $this->monthlyCostTotal;
  }
  
  public function setSoleTenantFinding(ReportSummarySoleTenantFinding $soleTenantFinding)
  {
    $this->soleTenantFinding = $soleTenantFinding;
  }
  
  public function getSoleTenantFinding()
  {
    return $this->soleTenantFinding;
  }
  
  public function setVmwareEngineFinding(ReportSummaryVmwareEngineFinding $vmwareEngineFinding)
  {
    $this->vmwareEngineFinding = $vmwareEngineFinding;
  }
  
  public function getVmwareEngineFinding()
  {
    return $this->vmwareEngineFinding;
  }
}


class_alias(ReportSummaryGroupPreferenceSetFinding::class, 'Google_Service_MigrationCenterAPI_ReportSummaryGroupPreferenceSetFinding');
