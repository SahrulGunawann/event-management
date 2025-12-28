<?php


namespace Google\Service\FirebaseManagement;

class AdminSdkConfig extends \Google\Model
{
  
  public $databaseURL;
  
  public $locationId;
  
  public $projectId;
  
  public $storageBucket;

  
  public function setDatabaseURL($databaseURL)
  {
    $this->databaseURL = $databaseURL;
  }
  
  public function getDatabaseURL()
  {
    return $this->databaseURL;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setStorageBucket($storageBucket)
  {
    $this->storageBucket = $storageBucket;
  }
  
  public function getStorageBucket()
  {
    return $this->storageBucket;
  }
}


class_alias(AdminSdkConfig::class, 'Google_Service_FirebaseManagement_AdminSdkConfig');
