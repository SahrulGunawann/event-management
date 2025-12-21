<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1FieldType extends \Google\Model
{
  protected $collectionElementTypeType = GoogleCloudDatapipelinesV1FieldType::class;
  protected $collectionElementTypeDataType = '';
  protected $logicalTypeType = GoogleCloudDatapipelinesV1LogicalType::class;
  protected $logicalTypeDataType = '';
  protected $mapTypeType = GoogleCloudDatapipelinesV1MapType::class;
  protected $mapTypeDataType = '';
  
  public $nullable;
  protected $rowSchemaType = GoogleCloudDatapipelinesV1Schema::class;
  protected $rowSchemaDataType = '';
  
  public $type;

  
  public function setCollectionElementType(GoogleCloudDatapipelinesV1FieldType $collectionElementType)
  {
    $this->collectionElementType = $collectionElementType;
  }
  
  public function getCollectionElementType()
  {
    return $this->collectionElementType;
  }
  
  public function setLogicalType(GoogleCloudDatapipelinesV1LogicalType $logicalType)
  {
    $this->logicalType = $logicalType;
  }
  
  public function getLogicalType()
  {
    return $this->logicalType;
  }
  
  public function setMapType(GoogleCloudDatapipelinesV1MapType $mapType)
  {
    $this->mapType = $mapType;
  }
  
  public function getMapType()
  {
    return $this->mapType;
  }
  
  public function setNullable($nullable)
  {
    $this->nullable = $nullable;
  }
  
  public function getNullable()
  {
    return $this->nullable;
  }
  
  public function setRowSchema(GoogleCloudDatapipelinesV1Schema $rowSchema)
  {
    $this->rowSchema = $rowSchema;
  }
  
  public function getRowSchema()
  {
    return $this->rowSchema;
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


class_alias(GoogleCloudDatapipelinesV1FieldType::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1FieldType');
