<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DiscoveryEvent extends \Google\Model
{
  
  public const TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const TYPE_CONFIG = 'CONFIG';
  
  public const TYPE_ENTITY_CREATED = 'ENTITY_CREATED';
  
  public const TYPE_ENTITY_UPDATED = 'ENTITY_UPDATED';
  
  public const TYPE_ENTITY_DELETED = 'ENTITY_DELETED';
  
  public const TYPE_PARTITION_CREATED = 'PARTITION_CREATED';
  
  public const TYPE_PARTITION_UPDATED = 'PARTITION_UPDATED';
  
  public const TYPE_PARTITION_DELETED = 'PARTITION_DELETED';
  
  public const TYPE_TABLE_PUBLISHED = 'TABLE_PUBLISHED';
  
  public const TYPE_TABLE_UPDATED = 'TABLE_UPDATED';
  
  public const TYPE_TABLE_IGNORED = 'TABLE_IGNORED';
  
  public const TYPE_TABLE_DELETED = 'TABLE_DELETED';
  protected $actionType = GoogleCloudDataplexV1DiscoveryEventActionDetails::class;
  protected $actionDataType = '';
  
  public $assetId;
  protected $configType = GoogleCloudDataplexV1DiscoveryEventConfigDetails::class;
  protected $configDataType = '';
  
  public $dataLocation;
  
  public $datascanId;
  protected $entityType = GoogleCloudDataplexV1DiscoveryEventEntityDetails::class;
  protected $entityDataType = '';
  
  public $lakeId;
  
  public $message;
  protected $partitionType = GoogleCloudDataplexV1DiscoveryEventPartitionDetails::class;
  protected $partitionDataType = '';
  protected $tableType = GoogleCloudDataplexV1DiscoveryEventTableDetails::class;
  protected $tableDataType = '';
  
  public $type;
  
  public $zoneId;

  
  public function setAction(GoogleCloudDataplexV1DiscoveryEventActionDetails $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setAssetId($assetId)
  {
    $this->assetId = $assetId;
  }
  
  public function getAssetId()
  {
    return $this->assetId;
  }
  
  public function setConfig(GoogleCloudDataplexV1DiscoveryEventConfigDetails $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setDataLocation($dataLocation)
  {
    $this->dataLocation = $dataLocation;
  }
  
  public function getDataLocation()
  {
    return $this->dataLocation;
  }
  
  public function setDatascanId($datascanId)
  {
    $this->datascanId = $datascanId;
  }
  
  public function getDatascanId()
  {
    return $this->datascanId;
  }
  
  public function setEntity(GoogleCloudDataplexV1DiscoveryEventEntityDetails $entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setLakeId($lakeId)
  {
    $this->lakeId = $lakeId;
  }
  
  public function getLakeId()
  {
    return $this->lakeId;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPartition(GoogleCloudDataplexV1DiscoveryEventPartitionDetails $partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
  
  public function setTable(GoogleCloudDataplexV1DiscoveryEventTableDetails $table)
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
  
  public function setZoneId($zoneId)
  {
    $this->zoneId = $zoneId;
  }
  
  public function getZoneId()
  {
    return $this->zoneId;
  }
}


class_alias(GoogleCloudDataplexV1DiscoveryEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DiscoveryEvent');
