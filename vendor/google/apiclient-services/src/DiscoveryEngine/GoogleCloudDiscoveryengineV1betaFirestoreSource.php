<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaFirestoreSource extends \Google\Model
{
  
  public $collectionId;
  
  public $databaseId;
  
  public $gcsStagingDir;
  
  public $projectId;

  
  public function setCollectionId($collectionId)
  {
    $this->collectionId = $collectionId;
  }
  
  public function getCollectionId()
  {
    return $this->collectionId;
  }
  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setGcsStagingDir($gcsStagingDir)
  {
    $this->gcsStagingDir = $gcsStagingDir;
  }
  
  public function getGcsStagingDir()
  {
    return $this->gcsStagingDir;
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


class_alias(GoogleCloudDiscoveryengineV1betaFirestoreSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaFirestoreSource');
