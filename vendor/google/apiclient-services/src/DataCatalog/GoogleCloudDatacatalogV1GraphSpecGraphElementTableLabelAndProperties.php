<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1GraphSpecGraphElementTableLabelAndProperties extends \Google\Collection
{
  protected $collection_key = 'properties';
  
  public $label;
  protected $propertiesType = GoogleCloudDatacatalogV1GraphSpecGraphElementTableProperty::class;
  protected $propertiesDataType = 'array';

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(GoogleCloudDatacatalogV1GraphSpecGraphElementTableLabelAndProperties::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1GraphSpecGraphElementTableLabelAndProperties');
