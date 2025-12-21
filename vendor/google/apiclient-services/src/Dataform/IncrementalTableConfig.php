<?php


namespace Google\Service\Dataform;

class IncrementalTableConfig extends \Google\Collection
{
  protected $collection_key = 'uniqueKeyParts';
  
  public $incrementalPostOperations;
  
  public $incrementalPreOperations;
  
  public $incrementalSelectQuery;
  
  public $refreshDisabled;
  
  public $uniqueKeyParts;
  
  public $updatePartitionFilter;

  
  public function setIncrementalPostOperations($incrementalPostOperations)
  {
    $this->incrementalPostOperations = $incrementalPostOperations;
  }
  
  public function getIncrementalPostOperations()
  {
    return $this->incrementalPostOperations;
  }
  
  public function setIncrementalPreOperations($incrementalPreOperations)
  {
    $this->incrementalPreOperations = $incrementalPreOperations;
  }
  
  public function getIncrementalPreOperations()
  {
    return $this->incrementalPreOperations;
  }
  
  public function setIncrementalSelectQuery($incrementalSelectQuery)
  {
    $this->incrementalSelectQuery = $incrementalSelectQuery;
  }
  
  public function getIncrementalSelectQuery()
  {
    return $this->incrementalSelectQuery;
  }
  
  public function setRefreshDisabled($refreshDisabled)
  {
    $this->refreshDisabled = $refreshDisabled;
  }
  
  public function getRefreshDisabled()
  {
    return $this->refreshDisabled;
  }
  
  public function setUniqueKeyParts($uniqueKeyParts)
  {
    $this->uniqueKeyParts = $uniqueKeyParts;
  }
  
  public function getUniqueKeyParts()
  {
    return $this->uniqueKeyParts;
  }
  
  public function setUpdatePartitionFilter($updatePartitionFilter)
  {
    $this->updatePartitionFilter = $updatePartitionFilter;
  }
  
  public function getUpdatePartitionFilter()
  {
    return $this->updatePartitionFilter;
  }
}


class_alias(IncrementalTableConfig::class, 'Google_Service_Dataform_IncrementalTableConfig');
