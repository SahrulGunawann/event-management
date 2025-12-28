<?php


namespace Google\Service\Spanner;

class StructType extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = Field::class;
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


class_alias(StructType::class, 'Google_Service_Spanner_StructType');
