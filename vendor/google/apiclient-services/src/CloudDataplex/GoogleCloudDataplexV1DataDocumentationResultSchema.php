<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDocumentationResultSchema extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = GoogleCloudDataplexV1DataDocumentationResultField::class;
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


class_alias(GoogleCloudDataplexV1DataDocumentationResultSchema::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDocumentationResultSchema');
