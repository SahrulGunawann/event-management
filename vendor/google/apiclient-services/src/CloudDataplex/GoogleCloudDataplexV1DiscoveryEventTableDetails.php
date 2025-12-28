<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DiscoveryEventTableDetails extends \Google\Model
{
  
  public const TYPE_TABLE_TYPE_UNSPECIFIED = 'TABLE_TYPE_UNSPECIFIED';
  
  public const TYPE_EXTERNAL_TABLE = 'EXTERNAL_TABLE';
  
  public const TYPE_BIGLAKE_TABLE = 'BIGLAKE_TABLE';
  
  public const TYPE_OBJECT_TABLE = 'OBJECT_TABLE';
  
  public $table;
  
  public $type;

  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDataplexV1DiscoveryEventTableDetails::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DiscoveryEventTableDetails');
