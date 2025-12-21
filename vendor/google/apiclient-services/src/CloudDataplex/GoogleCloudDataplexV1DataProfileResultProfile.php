<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileResultProfile extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = GoogleCloudDataplexV1DataProfileResultProfileField::class;
  protected $fieldsDataType = 'array';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileResultProfile::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileResultProfile');
