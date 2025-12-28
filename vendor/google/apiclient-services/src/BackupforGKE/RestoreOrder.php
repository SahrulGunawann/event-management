<?php


namespace Google\Service\BackupforGKE;

class RestoreOrder extends \Google\Collection
{
  protected $collection_key = 'groupKindDependencies';
  protected $groupKindDependenciesType = GroupKindDependency::class;
  protected $groupKindDependenciesDataType = 'array';

  
  public function setGroupKindDependencies($groupKindDependencies)
  {
    $this->groupKindDependencies = $groupKindDependencies;
  }
  
  public function getGroupKindDependencies()
  {
    return $this->groupKindDependencies;
  }
}


class_alias(RestoreOrder::class, 'Google_Service_BackupforGKE_RestoreOrder');
