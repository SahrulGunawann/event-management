<?php


namespace Google\Service\Bigquery;

class SparkLoggingInfo extends \Google\Model
{
  
  public $projectId;
  
  public $resourceType;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(SparkLoggingInfo::class, 'Google_Service_Bigquery_SparkLoggingInfo');
