<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1RawSchemaInfo extends \Google\Model
{
  
  public $rawSchema;
  
  public $type;

  
  public function setRawSchema($rawSchema)
  {
    $this->rawSchema = $rawSchema;
  }
  
  public function getRawSchema()
  {
    return $this->rawSchema;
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


class_alias(GoogleCloudDatapipelinesV1RawSchemaInfo::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1RawSchemaInfo');
