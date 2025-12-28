<?php


namespace Google\Service\Vault;

class SharedDriveInfo extends \Google\Collection
{
  protected $collection_key = 'sharedDriveIds';
  
  public $sharedDriveIds;

  
  public function setSharedDriveIds($sharedDriveIds)
  {
    $this->sharedDriveIds = $sharedDriveIds;
  }
  
  public function getSharedDriveIds()
  {
    return $this->sharedDriveIds;
  }
}


class_alias(SharedDriveInfo::class, 'Google_Service_Vault_SharedDriveInfo');
