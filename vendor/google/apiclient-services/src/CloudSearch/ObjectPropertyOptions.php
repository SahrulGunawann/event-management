<?php


namespace Google\Service\CloudSearch;

class ObjectPropertyOptions extends \Google\Collection
{
  protected $collection_key = 'subobjectProperties';
  protected $subobjectPropertiesType = PropertyDefinition::class;
  protected $subobjectPropertiesDataType = 'array';

  
  public function setSubobjectProperties($subobjectProperties)
  {
    $this->subobjectProperties = $subobjectProperties;
  }
  
  public function getSubobjectProperties()
  {
    return $this->subobjectProperties;
  }
}


class_alias(ObjectPropertyOptions::class, 'Google_Service_CloudSearch_ObjectPropertyOptions');
