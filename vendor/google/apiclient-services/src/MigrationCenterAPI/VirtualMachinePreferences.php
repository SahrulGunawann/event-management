<?php


namespace Google\Service\MigrationCenterAPI;

class VirtualMachinePreferences extends \Google\Model
{
  
  public const COMMITMENT_PLAN_COMMITMENT_PLAN_UNSPECIFIED = 'COMMITMENT_PLAN_UNSPECIFIED';
  
  public const COMMITMENT_PLAN_COMMITMENT_PLAN_NONE = 'COMMITMENT_PLAN_NONE';
  
  public const COMMITMENT_PLAN_COMMITMENT_PLAN_ONE_YEAR = 'COMMITMENT_PLAN_ONE_YEAR';
  
  public const COMMITMENT_PLAN_COMMITMENT_PLAN_THREE_YEARS = 'COMMITMENT_PLAN_THREE_YEARS';
  
  public const SIZING_OPTIMIZATION_STRATEGY_SIZING_OPTIMIZATION_STRATEGY_UNSPECIFIED = 'SIZING_OPTIMIZATION_STRATEGY_UNSPECIFIED';
  
  public const SIZING_OPTIMIZATION_STRATEGY_SIZING_OPTIMIZATION_STRATEGY_SAME_AS_SOURCE = 'SIZING_OPTIMIZATION_STRATEGY_SAME_AS_SOURCE';
  
  public const SIZING_OPTIMIZATION_STRATEGY_SIZING_OPTIMIZATION_STRATEGY_MODERATE = 'SIZING_OPTIMIZATION_STRATEGY_MODERATE';
  
  public const SIZING_OPTIMIZATION_STRATEGY_SIZING_OPTIMIZATION_STRATEGY_AGGRESSIVE = 'SIZING_OPTIMIZATION_STRATEGY_AGGRESSIVE';
  
  public const TARGET_PRODUCT_COMPUTE_MIGRATION_TARGET_PRODUCT_UNSPECIFIED = 'COMPUTE_MIGRATION_TARGET_PRODUCT_UNSPECIFIED';
  
  public const TARGET_PRODUCT_COMPUTE_MIGRATION_TARGET_PRODUCT_COMPUTE_ENGINE = 'COMPUTE_MIGRATION_TARGET_PRODUCT_COMPUTE_ENGINE';
  
  public const TARGET_PRODUCT_COMPUTE_MIGRATION_TARGET_PRODUCT_VMWARE_ENGINE = 'COMPUTE_MIGRATION_TARGET_PRODUCT_VMWARE_ENGINE';
  
  public const TARGET_PRODUCT_COMPUTE_MIGRATION_TARGET_PRODUCT_SOLE_TENANCY = 'COMPUTE_MIGRATION_TARGET_PRODUCT_SOLE_TENANCY';
  
  public $commitmentPlan;
  protected $computeEnginePreferencesType = ComputeEnginePreferences::class;
  protected $computeEnginePreferencesDataType = '';
  protected $regionPreferencesType = RegionPreferences::class;
  protected $regionPreferencesDataType = '';
  
  public $sizingOptimizationStrategy;
  protected $soleTenancyPreferencesType = SoleTenancyPreferences::class;
  protected $soleTenancyPreferencesDataType = '';
  
  public $targetProduct;
  protected $vmwareEnginePreferencesType = VmwareEnginePreferences::class;
  protected $vmwareEnginePreferencesDataType = '';

  
  public function setCommitmentPlan($commitmentPlan)
  {
    $this->commitmentPlan = $commitmentPlan;
  }
  
  public function getCommitmentPlan()
  {
    return $this->commitmentPlan;
  }
  
  public function setComputeEnginePreferences(ComputeEnginePreferences $computeEnginePreferences)
  {
    $this->computeEnginePreferences = $computeEnginePreferences;
  }
  
  public function getComputeEnginePreferences()
  {
    return $this->computeEnginePreferences;
  }
  
  public function setRegionPreferences(RegionPreferences $regionPreferences)
  {
    $this->regionPreferences = $regionPreferences;
  }
  
  public function getRegionPreferences()
  {
    return $this->regionPreferences;
  }
  
  public function setSizingOptimizationStrategy($sizingOptimizationStrategy)
  {
    $this->sizingOptimizationStrategy = $sizingOptimizationStrategy;
  }
  
  public function getSizingOptimizationStrategy()
  {
    return $this->sizingOptimizationStrategy;
  }
  
  public function setSoleTenancyPreferences(SoleTenancyPreferences $soleTenancyPreferences)
  {
    $this->soleTenancyPreferences = $soleTenancyPreferences;
  }
  
  public function getSoleTenancyPreferences()
  {
    return $this->soleTenancyPreferences;
  }
  
  public function setTargetProduct($targetProduct)
  {
    $this->targetProduct = $targetProduct;
  }
  
  public function getTargetProduct()
  {
    return $this->targetProduct;
  }
  
  public function setVmwareEnginePreferences(VmwareEnginePreferences $vmwareEnginePreferences)
  {
    $this->vmwareEnginePreferences = $vmwareEnginePreferences;
  }
  
  public function getVmwareEnginePreferences()
  {
    return $this->vmwareEnginePreferences;
  }
}


class_alias(VirtualMachinePreferences::class, 'Google_Service_MigrationCenterAPI_VirtualMachinePreferences');
