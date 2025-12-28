<?php


namespace Google\Service\Dataform;

class InvocationConfig extends \Google\Collection
{
  
  public const QUERY_PRIORITY_QUERY_PRIORITY_UNSPECIFIED = 'QUERY_PRIORITY_UNSPECIFIED';
  
  public const QUERY_PRIORITY_INTERACTIVE = 'INTERACTIVE';
  
  public const QUERY_PRIORITY_BATCH = 'BATCH';
  protected $collection_key = 'includedTargets';
  
  public $fullyRefreshIncrementalTablesEnabled;
  
  public $includedTags;
  protected $includedTargetsType = Target::class;
  protected $includedTargetsDataType = 'array';
  
  public $queryPriority;
  
  public $serviceAccount;
  
  public $transitiveDependenciesIncluded;
  
  public $transitiveDependentsIncluded;

  
  public function setFullyRefreshIncrementalTablesEnabled($fullyRefreshIncrementalTablesEnabled)
  {
    $this->fullyRefreshIncrementalTablesEnabled = $fullyRefreshIncrementalTablesEnabled;
  }
  
  public function getFullyRefreshIncrementalTablesEnabled()
  {
    return $this->fullyRefreshIncrementalTablesEnabled;
  }
  
  public function setIncludedTags($includedTags)
  {
    $this->includedTags = $includedTags;
  }
  
  public function getIncludedTags()
  {
    return $this->includedTags;
  }
  
  public function setIncludedTargets($includedTargets)
  {
    $this->includedTargets = $includedTargets;
  }
  
  public function getIncludedTargets()
  {
    return $this->includedTargets;
  }
  
  public function setQueryPriority($queryPriority)
  {
    $this->queryPriority = $queryPriority;
  }
  
  public function getQueryPriority()
  {
    return $this->queryPriority;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setTransitiveDependenciesIncluded($transitiveDependenciesIncluded)
  {
    $this->transitiveDependenciesIncluded = $transitiveDependenciesIncluded;
  }
  
  public function getTransitiveDependenciesIncluded()
  {
    return $this->transitiveDependenciesIncluded;
  }
  
  public function setTransitiveDependentsIncluded($transitiveDependentsIncluded)
  {
    $this->transitiveDependentsIncluded = $transitiveDependentsIncluded;
  }
  
  public function getTransitiveDependentsIncluded()
  {
    return $this->transitiveDependentsIncluded;
  }
}


class_alias(InvocationConfig::class, 'Google_Service_Dataform_InvocationConfig');
