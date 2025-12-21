<?php


namespace Google\Service\VMMigrationService;

class RemoveGroupMigrationRequest extends \Google\Model
{
  
  public $migratingVm;

  
  public function setMigratingVm($migratingVm)
  {
    $this->migratingVm = $migratingVm;
  }
  
  public function getMigratingVm()
  {
    return $this->migratingVm;
  }
}


class_alias(RemoveGroupMigrationRequest::class, 'Google_Service_VMMigrationService_RemoveGroupMigrationRequest');
