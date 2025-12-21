<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1Row extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $schemaType = GoogleCloudDatapipelinesV1SchemaSource::class;
  protected $schemaDataType = '';
  protected $valuesType = GoogleCloudDatapipelinesV1FieldValue::class;
  protected $valuesDataType = 'array';

  
  public function setSchema(GoogleCloudDatapipelinesV1SchemaSource $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudDatapipelinesV1Row::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1Row');
