<?php


namespace Google\Service\CloudSearch;

class ObjectValues extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = StructuredDataObject::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(ObjectValues::class, 'Google_Service_CloudSearch_ObjectValues');
