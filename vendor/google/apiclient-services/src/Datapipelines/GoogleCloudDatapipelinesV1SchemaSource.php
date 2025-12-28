<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1SchemaSource extends \Google\Model
{
  protected $localSchemaType = GoogleCloudDatapipelinesV1Schema::class;
  protected $localSchemaDataType = '';
  
  public $referenceId;

  
  public function setLocalSchema(GoogleCloudDatapipelinesV1Schema $localSchema)
  {
    $this->localSchema = $localSchema;
  }
  
  public function getLocalSchema()
  {
    return $this->localSchema;
  }
  
  public function setReferenceId($referenceId)
  {
    $this->referenceId = $referenceId;
  }
  
  public function getReferenceId()
  {
    return $this->referenceId;
  }
}


class_alias(GoogleCloudDatapipelinesV1SchemaSource::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1SchemaSource');
