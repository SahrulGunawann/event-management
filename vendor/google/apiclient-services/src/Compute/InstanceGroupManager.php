<?php


namespace Google\Service\Compute;

class InstanceGroupManager extends \Google\Collection
{
  
  public const LIST_MANAGED_INSTANCES_RESULTS_PAGELESS = 'PAGELESS';
  
  public const LIST_MANAGED_INSTANCES_RESULTS_PAGINATED = 'PAGINATED';
  protected $collection_key = 'versions';
  protected $allInstancesConfigType = InstanceGroupManagerAllInstancesConfig::class;
  protected $allInstancesConfigDataType = '';
  protected $autoHealingPoliciesType = InstanceGroupManagerAutoHealingPolicy::class;
  protected $autoHealingPoliciesDataType = 'array';
  
  public $baseInstanceName;
  
  public $creationTimestamp;
  protected $currentActionsType = InstanceGroupManagerActionsSummary::class;
  protected $currentActionsDataType = '';
  
  public $description;
  protected $distributionPolicyType = DistributionPolicy::class;
  protected $distributionPolicyDataType = '';
  
  public $fingerprint;
  
  public $id;
  protected $instanceFlexibilityPolicyType = InstanceGroupManagerInstanceFlexibilityPolicy::class;
  protected $instanceFlexibilityPolicyDataType = '';
  
  public $instanceGroup;
  protected $instanceLifecyclePolicyType = InstanceGroupManagerInstanceLifecyclePolicy::class;
  protected $instanceLifecyclePolicyDataType = '';
  
  public $instanceTemplate;
  
  public $kind;
  
  public $listManagedInstancesResults;
  
  public $name;
  protected $namedPortsType = NamedPort::class;
  protected $namedPortsDataType = 'array';
  
  public $region;
  protected $resourcePoliciesType = InstanceGroupManagerResourcePolicies::class;
  protected $resourcePoliciesDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $selfLink;
  protected $standbyPolicyType = InstanceGroupManagerStandbyPolicy::class;
  protected $standbyPolicyDataType = '';
  protected $statefulPolicyType = StatefulPolicy::class;
  protected $statefulPolicyDataType = '';
  protected $statusType = InstanceGroupManagerStatus::class;
  protected $statusDataType = '';
  
  public $targetPools;
  
  public $targetSize;
  
  public $targetStoppedSize;
  
  public $targetSuspendedSize;
  protected $updatePolicyType = InstanceGroupManagerUpdatePolicy::class;
  protected $updatePolicyDataType = '';
  protected $versionsType = InstanceGroupManagerVersion::class;
  protected $versionsDataType = 'array';
  
  public $zone;

  
  public function setAllInstancesConfig(InstanceGroupManagerAllInstancesConfig $allInstancesConfig)
  {
    $this->allInstancesConfig = $allInstancesConfig;
  }
  
  public function getAllInstancesConfig()
  {
    return $this->allInstancesConfig;
  }
  
  public function setAutoHealingPolicies($autoHealingPolicies)
  {
    $this->autoHealingPolicies = $autoHealingPolicies;
  }
  
  public function getAutoHealingPolicies()
  {
    return $this->autoHealingPolicies;
  }
  
  public function setBaseInstanceName($baseInstanceName)
  {
    $this->baseInstanceName = $baseInstanceName;
  }
  
  public function getBaseInstanceName()
  {
    return $this->baseInstanceName;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setCurrentActions(InstanceGroupManagerActionsSummary $currentActions)
  {
    $this->currentActions = $currentActions;
  }
  
  public function getCurrentActions()
  {
    return $this->currentActions;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDistributionPolicy(DistributionPolicy $distributionPolicy)
  {
    $this->distributionPolicy = $distributionPolicy;
  }
  
  public function getDistributionPolicy()
  {
    return $this->distributionPolicy;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstanceFlexibilityPolicy(InstanceGroupManagerInstanceFlexibilityPolicy $instanceFlexibilityPolicy)
  {
    $this->instanceFlexibilityPolicy = $instanceFlexibilityPolicy;
  }
  
  public function getInstanceFlexibilityPolicy()
  {
    return $this->instanceFlexibilityPolicy;
  }
  
  public function setInstanceGroup($instanceGroup)
  {
    $this->instanceGroup = $instanceGroup;
  }
  
  public function getInstanceGroup()
  {
    return $this->instanceGroup;
  }
  
  public function setInstanceLifecyclePolicy(InstanceGroupManagerInstanceLifecyclePolicy $instanceLifecyclePolicy)
  {
    $this->instanceLifecyclePolicy = $instanceLifecyclePolicy;
  }
  
  public function getInstanceLifecyclePolicy()
  {
    return $this->instanceLifecyclePolicy;
  }
  
  public function setInstanceTemplate($instanceTemplate)
  {
    $this->instanceTemplate = $instanceTemplate;
  }
  
  public function getInstanceTemplate()
  {
    return $this->instanceTemplate;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setListManagedInstancesResults($listManagedInstancesResults)
  {
    $this->listManagedInstancesResults = $listManagedInstancesResults;
  }
  
  public function getListManagedInstancesResults()
  {
    return $this->listManagedInstancesResults;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamedPorts($namedPorts)
  {
    $this->namedPorts = $namedPorts;
  }
  
  public function getNamedPorts()
  {
    return $this->namedPorts;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setResourcePolicies(InstanceGroupManagerResourcePolicies $resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStandbyPolicy(InstanceGroupManagerStandbyPolicy $standbyPolicy)
  {
    $this->standbyPolicy = $standbyPolicy;
  }
  
  public function getStandbyPolicy()
  {
    return $this->standbyPolicy;
  }
  
  public function setStatefulPolicy(StatefulPolicy $statefulPolicy)
  {
    $this->statefulPolicy = $statefulPolicy;
  }
  
  public function getStatefulPolicy()
  {
    return $this->statefulPolicy;
  }
  
  public function setStatus(InstanceGroupManagerStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetPools($targetPools)
  {
    $this->targetPools = $targetPools;
  }
  
  public function getTargetPools()
  {
    return $this->targetPools;
  }
  
  public function setTargetSize($targetSize)
  {
    $this->targetSize = $targetSize;
  }
  
  public function getTargetSize()
  {
    return $this->targetSize;
  }
  
  public function setTargetStoppedSize($targetStoppedSize)
  {
    $this->targetStoppedSize = $targetStoppedSize;
  }
  
  public function getTargetStoppedSize()
  {
    return $this->targetStoppedSize;
  }
  
  public function setTargetSuspendedSize($targetSuspendedSize)
  {
    $this->targetSuspendedSize = $targetSuspendedSize;
  }
  
  public function getTargetSuspendedSize()
  {
    return $this->targetSuspendedSize;
  }
  
  public function setUpdatePolicy(InstanceGroupManagerUpdatePolicy $updatePolicy)
  {
    $this->updatePolicy = $updatePolicy;
  }
  
  public function getUpdatePolicy()
  {
    return $this->updatePolicy;
  }
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(InstanceGroupManager::class, 'Google_Service_Compute_InstanceGroupManager');
