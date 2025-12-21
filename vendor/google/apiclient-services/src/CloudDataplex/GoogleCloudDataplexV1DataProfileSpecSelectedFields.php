<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileSpecSelectedFields extends \Google\Collection
{
  protected $collection_key = 'fieldNames';
  
  public $fieldNames;

  
  public function setFieldNames($fieldNames)
  {
    $this->fieldNames = $fieldNames;
  }
  
  public function getFieldNames()
  {
    return $this->fieldNames;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileSpecSelectedFields::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileSpecSelectedFields');
