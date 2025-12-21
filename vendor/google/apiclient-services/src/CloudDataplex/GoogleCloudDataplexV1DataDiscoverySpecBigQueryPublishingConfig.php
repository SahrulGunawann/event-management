<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDiscoverySpecBigQueryPublishingConfig extends \Google\Model
{
  
  public const TABLE_TYPE_TABLE_TYPE_UNSPECIFIED = 'TABLE_TYPE_UNSPECIFIED';
  
  public const TABLE_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const TABLE_TYPE_BIGLAKE = 'BIGLAKE';
  
  public $connection;
  
  public $location;
  
  public $project;
  
  public $tableType;

  
  public function setConnection($connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setTableType($tableType)
  {
    $this->tableType = $tableType;
  }
  
  public function getTableType()
  {
    return $this->tableType;
  }
}


class_alias(GoogleCloudDataplexV1DataDiscoverySpecBigQueryPublishingConfig::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDiscoverySpecBigQueryPublishingConfig');
