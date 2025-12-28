<?php


namespace Google\Service\Datastore;

class PartitionId extends \Google\Model
{
  
  public $databaseId;
  
  public $namespaceId;
  
  public $projectId;

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setNamespaceId($namespaceId)
  {
    $this->namespaceId = $namespaceId;
  }
  
  public function getNamespaceId()
  {
    return $this->namespaceId;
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


class_alias(PartitionId::class, 'Google_Service_Datastore_PartitionId');
