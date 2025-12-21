<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoEventBusProperties extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $propertiesType = EnterpriseCrmEventbusProtoPropertyEntry::class;
  protected $propertiesDataType = 'array';

  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(EnterpriseCrmEventbusProtoEventBusProperties::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoEventBusProperties');
