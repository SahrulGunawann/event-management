<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1ComputeSchemaRequest extends \Google\Collection
{
  protected $collection_key = 'inputSchemas';
  protected $configType = GoogleCloudDatapipelinesV1ConfiguredTransform::class;
  protected $configDataType = '';
  protected $inputSchemasType = GoogleCloudDatapipelinesV1Schema::class;
  protected $inputSchemasDataType = 'array';
  protected $rawSchemaType = GoogleCloudDatapipelinesV1RawSchemaInfo::class;
  protected $rawSchemaDataType = '';

  
  public function setConfig(GoogleCloudDatapipelinesV1ConfiguredTransform $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setInputSchemas($inputSchemas)
  {
    $this->inputSchemas = $inputSchemas;
  }
  
  public function getInputSchemas()
  {
    return $this->inputSchemas;
  }
  
  public function setRawSchema(GoogleCloudDatapipelinesV1RawSchemaInfo $rawSchema)
  {
    $this->rawSchema = $rawSchema;
  }
  
  public function getRawSchema()
  {
    return $this->rawSchema;
  }
}


class_alias(GoogleCloudDatapipelinesV1ComputeSchemaRequest::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1ComputeSchemaRequest');
