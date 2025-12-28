<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1Field extends \Google\Model
{
  
  public $name;
  protected $typeType = GoogleCloudDatapipelinesV1FieldType::class;
  protected $typeDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType(GoogleCloudDatapipelinesV1FieldType $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDatapipelinesV1Field::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1Field');
