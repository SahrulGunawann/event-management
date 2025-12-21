<?php


namespace Google\Service\MigrationCenterAPI;

class SoleTenancyPreferences extends \Google\Collection
{
  
  public const COMMITMENT_PLAN_COMMITMENT_PLAN_UNSPECIFIED = 'COMMITMENT_PLAN_UNSPECIFIED';
  
  public const COMMITMENT_PLAN_ON_DEMAND = 'ON_DEMAND';
  
  public const COMMITMENT_PLAN_COMMITMENT_1_YEAR = 'COMMITMENT_1_YEAR';
  
  public const COMMITMENT_PLAN_COMMITMENT_3_YEAR = 'COMMITMENT_3_YEAR';
  
  public const HOST_MAINTENANCE_POLICY_HOST_MAINTENANCE_POLICY_UNSPECIFIED = 'HOST_MAINTENANCE_POLICY_UNSPECIFIED';
  
  public const HOST_MAINTENANCE_POLICY_HOST_MAINTENANCE_POLICY_DEFAULT = 'HOST_MAINTENANCE_POLICY_DEFAULT';
  
  public const HOST_MAINTENANCE_POLICY_HOST_MAINTENANCE_POLICY_RESTART_IN_PLACE = 'HOST_MAINTENANCE_POLICY_RESTART_IN_PLACE';
  
  public const HOST_MAINTENANCE_POLICY_HOST_MAINTENANCE_POLICY_MIGRATE_WITHIN_NODE_GROUP = 'HOST_MAINTENANCE_POLICY_MIGRATE_WITHIN_NODE_GROUP';
  protected $collection_key = 'nodeTypes';
  
  public $commitmentPlan;
  
  public $cpuOvercommitRatio;
  
  public $hostMaintenancePolicy;
  protected $nodeTypesType = SoleTenantNodeType::class;
  protected $nodeTypesDataType = 'array';

  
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
  
  public function setHostMaintenancePolicy($hostMaintenancePolicy)
  {
    $this->hostMaintenancePolicy = $hostMaintenancePolicy;
  }
  
  public function getHostMaintenancePolicy()
  {
    return $this->hostMaintenancePolicy;
  }
  
  public function setNodeTypes($nodeTypes)
  {
    $this->nodeTypes = $nodeTypes;
  }
  
  public function getNodeTypes()
  {
    return $this->nodeTypes;
  }
}


class_alias(SoleTenancyPreferences::class, 'Google_Service_MigrationCenterAPI_SoleTenancyPreferences');
