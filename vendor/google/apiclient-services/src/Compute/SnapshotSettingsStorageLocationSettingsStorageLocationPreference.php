<?php


namespace Google\Service\Compute;

class SnapshotSettingsStorageLocationSettingsStorageLocationPreference extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(SnapshotSettingsStorageLocationSettingsStorageLocationPreference::class, 'Google_Service_Compute_SnapshotSettingsStorageLocationSettingsStorageLocationPreference');
