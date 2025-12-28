<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DatabaseResourceReference extends \Google\Model
{
  
  public $database;
  
  public $databaseResource;
  
  public $instance;
  
  public $projectId;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDatabaseResource($databaseResource)
  {
    $this->databaseResource = $databaseResource;
  }
  
  public function getDatabaseResource()
  {
    return $this->databaseResource;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GooglePrivacyDlpV2DatabaseResourceReference::class, 'Google_Service_DLP_GooglePrivacyDlpV2DatabaseResourceReference');
