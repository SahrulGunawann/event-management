<?php


namespace Google\Service\VMMigrationService;

class Group extends \Google\Model
{
  
  public const MIGRATION_TARGET_TYPE_MIGRATION_TARGET_TYPE_UNSPECIFIED = 'MIGRATION_TARGET_TYPE_UNSPECIFIED';
  
  public const MIGRATION_TARGET_TYPE_MIGRATION_TARGET_TYPE_GCE = 'MIGRATION_TARGET_TYPE_GCE';
  
  public const MIGRATION_TARGET_TYPE_MIGRATION_TARGET_TYPE_DISKS = 'MIGRATION_TARGET_TYPE_DISKS';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $migrationTargetType;
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMigrationTargetType($migrationTargetType)
  {
    $this->migrationTargetType = $migrationTargetType;
  }
  
  public function getMigrationTargetType()
  {
    return $this->migrationTargetType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Group::class, 'Google_Service_VMMigrationService_Group');
