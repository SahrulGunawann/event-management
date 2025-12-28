<?php


namespace Google\Service\BackupforGKE;

class GroupKindDependency extends \Google\Model
{
  protected $requiringType = GroupKind::class;
  protected $requiringDataType = '';
  protected $satisfyingType = GroupKind::class;
  protected $satisfyingDataType = '';

  
  public function setRequiring(GroupKind $requiring)
  {
    $this->requiring = $requiring;
  }
  
  public function getRequiring()
  {
    return $this->requiring;
  }
  
  public function setSatisfying(GroupKind $satisfying)
  {
    $this->satisfying = $satisfying;
  }
  
  public function getSatisfying()
  {
    return $this->satisfying;
  }
}


class_alias(GroupKindDependency::class, 'Google_Service_BackupforGKE_GroupKindDependency');
