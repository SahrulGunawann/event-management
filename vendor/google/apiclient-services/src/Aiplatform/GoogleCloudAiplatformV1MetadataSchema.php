<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MetadataSchema extends \Google\Model
{
  
  public const SCHEMA_TYPE_METADATA_SCHEMA_TYPE_UNSPECIFIED = 'METADATA_SCHEMA_TYPE_UNSPECIFIED';
  
  public const SCHEMA_TYPE_ARTIFACT_TYPE = 'ARTIFACT_TYPE';
  
  public const SCHEMA_TYPE_EXECUTION_TYPE = 'EXECUTION_TYPE';
  
  public const SCHEMA_TYPE_CONTEXT_TYPE = 'CONTEXT_TYPE';
  
  public $createTime;
  
  public $description;
  
  public $name;
  
  public $schema;
  
  public $schemaType;
  
  public $schemaVersion;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchema($schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setSchemaType($schemaType)
  {
    $this->schemaType = $schemaType;
  }
  
  public function getSchemaType()
  {
    return $this->schemaType;
  }
  
  public function setSchemaVersion($schemaVersion)
  {
    $this->schemaVersion = $schemaVersion;
  }
  
  public function getSchemaVersion()
  {
    return $this->schemaVersion;
  }
}


class_alias(GoogleCloudAiplatformV1MetadataSchema::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MetadataSchema');
