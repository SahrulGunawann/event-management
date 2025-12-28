<?php


namespace Google\Service\CloudHealthcare;

class SchemaConfig extends \Google\Model
{
  
  public const SCHEMA_TYPE_SCHEMA_TYPE_UNSPECIFIED = 'SCHEMA_TYPE_UNSPECIFIED';
  
  public const SCHEMA_TYPE_ANALYTICS = 'ANALYTICS';
  
  public const SCHEMA_TYPE_ANALYTICS_V2 = 'ANALYTICS_V2';
  protected $lastUpdatedPartitionConfigType = TimePartitioning::class;
  protected $lastUpdatedPartitionConfigDataType = '';
  
  public $recursiveStructureDepth;
  
  public $schemaType;

  
  public function setLastUpdatedPartitionConfig(TimePartitioning $lastUpdatedPartitionConfig)
  {
    $this->lastUpdatedPartitionConfig = $lastUpdatedPartitionConfig;
  }
  
  public function getLastUpdatedPartitionConfig()
  {
    return $this->lastUpdatedPartitionConfig;
  }
  
  public function setRecursiveStructureDepth($recursiveStructureDepth)
  {
    $this->recursiveStructureDepth = $recursiveStructureDepth;
  }
  
  public function getRecursiveStructureDepth()
  {
    return $this->recursiveStructureDepth;
  }
  
  public function setSchemaType($schemaType)
  {
    $this->schemaType = $schemaType;
  }
  
  public function getSchemaType()
  {
    return $this->schemaType;
  }
}


class_alias(SchemaConfig::class, 'Google_Service_CloudHealthcare_SchemaConfig');
