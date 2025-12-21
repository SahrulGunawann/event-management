<?php


namespace Google\Service\Dataflow;

class SpannerIODetails extends \Google\Model
{
  
  public $databaseId;
  
  public $instanceId;
  
  public $projectId;

  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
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


class_alias(SpannerIODetails::class, 'Google_Service_Dataflow_SpannerIODetails');
