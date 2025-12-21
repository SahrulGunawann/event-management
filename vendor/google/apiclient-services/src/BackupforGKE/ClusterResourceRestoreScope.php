<?php


namespace Google\Service\BackupforGKE;

class ClusterResourceRestoreScope extends \Google\Collection
{
  protected $collection_key = 'selectedGroupKinds';
  
  public $allGroupKinds;
  protected $excludedGroupKindsType = GroupKind::class;
  protected $excludedGroupKindsDataType = 'array';
  
  public $noGroupKinds;
  protected $selectedGroupKindsType = GroupKind::class;
  protected $selectedGroupKindsDataType = 'array';

  
  public function setAllGroupKinds($allGroupKinds)
  {
    $this->allGroupKinds = $allGroupKinds;
  }
  
  public function getAllGroupKinds()
  {
    return $this->allGroupKinds;
  }
  
  public function setExcludedGroupKinds($excludedGroupKinds)
  {
    $this->excludedGroupKinds = $excludedGroupKinds;
  }
  
  public function getExcludedGroupKinds()
  {
    return $this->excludedGroupKinds;
  }
  
  public function setNoGroupKinds($noGroupKinds)
  {
    $this->noGroupKinds = $noGroupKinds;
  }
  
  public function getNoGroupKinds()
  {
    return $this->noGroupKinds;
  }
  
  public function setSelectedGroupKinds($selectedGroupKinds)
  {
    $this->selectedGroupKinds = $selectedGroupKinds;
  }
  
  public function getSelectedGroupKinds()
  {
    return $this->selectedGroupKinds;
  }
}


class_alias(ClusterResourceRestoreScope::class, 'Google_Service_BackupforGKE_ClusterResourceRestoreScope');
