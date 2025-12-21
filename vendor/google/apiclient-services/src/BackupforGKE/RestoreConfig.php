<?php


namespace Google\Service\BackupforGKE;

class RestoreConfig extends \Google\Collection
{
  
  public const CLUSTER_RESOURCE_CONFLICT_POLICY_CLUSTER_RESOURCE_CONFLICT_POLICY_UNSPECIFIED = 'CLUSTER_RESOURCE_CONFLICT_POLICY_UNSPECIFIED';
  
  public const CLUSTER_RESOURCE_CONFLICT_POLICY_USE_EXISTING_VERSION = 'USE_EXISTING_VERSION';
  
  public const CLUSTER_RESOURCE_CONFLICT_POLICY_USE_BACKUP_VERSION = 'USE_BACKUP_VERSION';
  
  public const NAMESPACED_RESOURCE_RESTORE_MODE_NAMESPACED_RESOURCE_RESTORE_MODE_UNSPECIFIED = 'NAMESPACED_RESOURCE_RESTORE_MODE_UNSPECIFIED';
  
  public const NAMESPACED_RESOURCE_RESTORE_MODE_DELETE_AND_RESTORE = 'DELETE_AND_RESTORE';
  
  public const NAMESPACED_RESOURCE_RESTORE_MODE_FAIL_ON_CONFLICT = 'FAIL_ON_CONFLICT';
  
  public const NAMESPACED_RESOURCE_RESTORE_MODE_MERGE_SKIP_ON_CONFLICT = 'MERGE_SKIP_ON_CONFLICT';
  
  public const NAMESPACED_RESOURCE_RESTORE_MODE_MERGE_REPLACE_VOLUME_ON_CONFLICT = 'MERGE_REPLACE_VOLUME_ON_CONFLICT';
  
  public const NAMESPACED_RESOURCE_RESTORE_MODE_MERGE_REPLACE_ON_CONFLICT = 'MERGE_REPLACE_ON_CONFLICT';
  
  public const VOLUME_DATA_RESTORE_POLICY_VOLUME_DATA_RESTORE_POLICY_UNSPECIFIED = 'VOLUME_DATA_RESTORE_POLICY_UNSPECIFIED';
  
  public const VOLUME_DATA_RESTORE_POLICY_RESTORE_VOLUME_DATA_FROM_BACKUP = 'RESTORE_VOLUME_DATA_FROM_BACKUP';
  
  public const VOLUME_DATA_RESTORE_POLICY_REUSE_VOLUME_HANDLE_FROM_BACKUP = 'REUSE_VOLUME_HANDLE_FROM_BACKUP';
  
  public const VOLUME_DATA_RESTORE_POLICY_NO_VOLUME_DATA_RESTORATION = 'NO_VOLUME_DATA_RESTORATION';
  protected $collection_key = 'volumeDataRestorePolicyBindings';
  
  public $allNamespaces;
  
  public $clusterResourceConflictPolicy;
  protected $clusterResourceRestoreScopeType = ClusterResourceRestoreScope::class;
  protected $clusterResourceRestoreScopeDataType = '';
  protected $excludedNamespacesType = Namespaces::class;
  protected $excludedNamespacesDataType = '';
  
  public $namespacedResourceRestoreMode;
  
  public $noNamespaces;
  protected $restoreOrderType = RestoreOrder::class;
  protected $restoreOrderDataType = '';
  protected $selectedApplicationsType = NamespacedNames::class;
  protected $selectedApplicationsDataType = '';
  protected $selectedNamespacesType = Namespaces::class;
  protected $selectedNamespacesDataType = '';
  protected $substitutionRulesType = SubstitutionRule::class;
  protected $substitutionRulesDataType = 'array';
  protected $transformationRulesType = TransformationRule::class;
  protected $transformationRulesDataType = 'array';
  
  public $volumeDataRestorePolicy;
  protected $volumeDataRestorePolicyBindingsType = VolumeDataRestorePolicyBinding::class;
  protected $volumeDataRestorePolicyBindingsDataType = 'array';

  
  public function setAllNamespaces($allNamespaces)
  {
    $this->allNamespaces = $allNamespaces;
  }
  
  public function getAllNamespaces()
  {
    return $this->allNamespaces;
  }
  
  public function setClusterResourceConflictPolicy($clusterResourceConflictPolicy)
  {
    $this->clusterResourceConflictPolicy = $clusterResourceConflictPolicy;
  }
  
  public function getClusterResourceConflictPolicy()
  {
    return $this->clusterResourceConflictPolicy;
  }
  
  public function setClusterResourceRestoreScope(ClusterResourceRestoreScope $clusterResourceRestoreScope)
  {
    $this->clusterResourceRestoreScope = $clusterResourceRestoreScope;
  }
  
  public function getClusterResourceRestoreScope()
  {
    return $this->clusterResourceRestoreScope;
  }
  
  public function setExcludedNamespaces(Namespaces $excludedNamespaces)
  {
    $this->excludedNamespaces = $excludedNamespaces;
  }
  
  public function getExcludedNamespaces()
  {
    return $this->excludedNamespaces;
  }
  
  public function setNamespacedResourceRestoreMode($namespacedResourceRestoreMode)
  {
    $this->namespacedResourceRestoreMode = $namespacedResourceRestoreMode;
  }
  
  public function getNamespacedResourceRestoreMode()
  {
    return $this->namespacedResourceRestoreMode;
  }
  
  public function setNoNamespaces($noNamespaces)
  {
    $this->noNamespaces = $noNamespaces;
  }
  
  public function getNoNamespaces()
  {
    return $this->noNamespaces;
  }
  
  public function setRestoreOrder(RestoreOrder $restoreOrder)
  {
    $this->restoreOrder = $restoreOrder;
  }
  
  public function getRestoreOrder()
  {
    return $this->restoreOrder;
  }
  
  public function setSelectedApplications(NamespacedNames $selectedApplications)
  {
    $this->selectedApplications = $selectedApplications;
  }
  
  public function getSelectedApplications()
  {
    return $this->selectedApplications;
  }
  
  public function setSelectedNamespaces(Namespaces $selectedNamespaces)
  {
    $this->selectedNamespaces = $selectedNamespaces;
  }
  
  public function getSelectedNamespaces()
  {
    return $this->selectedNamespaces;
  }
  
  public function setSubstitutionRules($substitutionRules)
  {
    $this->substitutionRules = $substitutionRules;
  }
  
  public function getSubstitutionRules()
  {
    return $this->substitutionRules;
  }
  
  public function setTransformationRules($transformationRules)
  {
    $this->transformationRules = $transformationRules;
  }
  
  public function getTransformationRules()
  {
    return $this->transformationRules;
  }
  
  public function setVolumeDataRestorePolicy($volumeDataRestorePolicy)
  {
    $this->volumeDataRestorePolicy = $volumeDataRestorePolicy;
  }
  
  public function getVolumeDataRestorePolicy()
  {
    return $this->volumeDataRestorePolicy;
  }
  
  public function setVolumeDataRestorePolicyBindings($volumeDataRestorePolicyBindings)
  {
    $this->volumeDataRestorePolicyBindings = $volumeDataRestorePolicyBindings;
  }
  
  public function getVolumeDataRestorePolicyBindings()
  {
    return $this->volumeDataRestorePolicyBindings;
  }
}


class_alias(RestoreConfig::class, 'Google_Service_BackupforGKE_RestoreConfig');
