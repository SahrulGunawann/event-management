<?php


namespace Google\Service\VMMigrationService;

class AddGroupMigrationRequest extends \Google\Model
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


class_alias(AddGroupMigrationRequest::class, 'Google_Service_VMMigrationService_AddGroupMigrationRequest');
