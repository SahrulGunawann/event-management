<?php


namespace Google\Service\Dataflow;

class DatastoreIODetails extends \Google\Model
{
  
  public $namespace;
  
  public $projectId;

  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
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


class_alias(DatastoreIODetails::class, 'Google_Service_Dataflow_DatastoreIODetails');
