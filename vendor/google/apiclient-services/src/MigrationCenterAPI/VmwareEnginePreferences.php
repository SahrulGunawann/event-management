<?php


namespace Google\Service\MigrationCenterAPI;

class VmwareEnginePreferences extends \Google\Model
{
  
  public const COMMITMENT_PLAN_COMMITMENT_PLAN_UNSPECIFIED = 'COMMITMENT_PLAN_UNSPECIFIED';
  
  public const COMMITMENT_PLAN_ON_DEMAND = 'ON_DEMAND';
  
  public const COMMITMENT_PLAN_COMMITMENT_1_YEAR_MONTHLY_PAYMENTS = 'COMMITMENT_1_YEAR_MONTHLY_PAYMENTS';
  
  public const COMMITMENT_PLAN_COMMITMENT_3_YEAR_MONTHLY_PAYMENTS = 'COMMITMENT_3_YEAR_MONTHLY_PAYMENTS';
  
  public const COMMITMENT_PLAN_COMMITMENT_1_YEAR_UPFRONT_PAYMENT = 'COMMITMENT_1_YEAR_UPFRONT_PAYMENT';
  
  public const COMMITMENT_PLAN_COMMITMENT_3_YEAR_UPFRONT_PAYMENT = 'COMMITMENT_3_YEAR_UPFRONT_PAYMENT';
  
  public $commitmentPlan;
  
  public $cpuOvercommitRatio;
  
  public $memoryOvercommitRatio;
  
  public $storageDeduplicationCompressionRatio;

  
  public function setCommitmentPlan($commitmentPlan)
  {
    $this->commitmentPlan = $commitmentPlan;
  }
  
  public function getCommitmentPlan()
  {
    return $this->commitmentPlan;
  }
  public function setCpuOvercommitRatio($cpuOvercommitRatio)
  {
    $this->cpuOvercommitRatio = $cpuOvercommitRatio;
  }
  public function getCpuOvercommitRatio()
  {
    return $this->cpuOvercommitRatio;
  }
  public function setMemoryOvercommitRatio($memoryOvercommitRatio)
  {
    $this->memoryOvercommitRatio = $memoryOvercommitRatio;
  }
  public function getMemoryOvercommitRatio()
  {
    return $this->memoryOvercommitRatio;
  }
  public function setStorageDeduplicationCompressionRatio($storageDeduplicationCompressionRatio)
  {
    $this->storageDeduplicationCompressionRatio = $storageDeduplicationCompressionRatio;
  }
  public function getStorageDeduplicationCompressionRatio()
  {
    return $this->storageDeduplicationCompressionRatio;
  }
}


class_alias(VmwareEnginePreferences::class, 'Google_Service_MigrationCenterAPI_VmwareEnginePreferences');
