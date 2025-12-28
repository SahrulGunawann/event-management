<?php


namespace Google\Service\FirebaseManagement;

class WebAppConfig extends \Google\Model
{
  
  public $apiKey;
  
  public $appId;
  
  public $authDomain;
  
  public $databaseURL;
  
  public $locationId;
  
  public $measurementId;
  
  public $messagingSenderId;
  
  public $projectId;
  
  public $projectNumber;
  
  public $realtimeDatabaseUrl;
  
  public $storageBucket;
  
  public $version;

  
  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }
  
  public function getApiKey()
  {
    return $this->apiKey;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAuthDomain($authDomain)
  {
    $this->authDomain = $authDomain;
  }
  
  public function getAuthDomain()
  {
    return $this->authDomain;
  }
  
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
  
  public function setMeasurementId($measurementId)
  {
    $this->measurementId = $measurementId;
  }
  
  public function getMeasurementId()
  {
    return $this->measurementId;
  }
  
  public function setMessagingSenderId($messagingSenderId)
  {
    $this->messagingSenderId = $messagingSenderId;
  }
  
  public function getMessagingSenderId()
  {
    return $this->messagingSenderId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
  
  public function setRealtimeDatabaseUrl($realtimeDatabaseUrl)
  {
    $this->realtimeDatabaseUrl = $realtimeDatabaseUrl;
  }
  
  public function getRealtimeDatabaseUrl()
  {
    return $this->realtimeDatabaseUrl;
  }
  
  public function setStorageBucket($storageBucket)
  {
    $this->storageBucket = $storageBucket;
  }
  
  public function getStorageBucket()
  {
    return $this->storageBucket;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(WebAppConfig::class, 'Google_Service_FirebaseManagement_WebAppConfig');
