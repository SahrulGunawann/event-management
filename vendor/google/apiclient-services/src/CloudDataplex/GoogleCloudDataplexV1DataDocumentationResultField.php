<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataDocumentationResultField extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $description;
  protected $fieldsType = GoogleCloudDataplexV1DataDocumentationResultField::class;
  protected $fieldsDataType = 'array';
  
  public $name;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDataplexV1DataDocumentationResultField::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataDocumentationResultField');
