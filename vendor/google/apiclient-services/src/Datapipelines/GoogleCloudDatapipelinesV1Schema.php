<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1Schema extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = GoogleCloudDatapipelinesV1Field::class;
  protected $fieldsDataType = 'array';
  
  public $referenceId;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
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


class_alias(GoogleCloudDatapipelinesV1Schema::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1Schema');
