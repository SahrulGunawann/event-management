<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1CustomOutputSpec extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $propertiesType = GoogleCloudSecuritycenterV1Property::class;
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


class_alias(GoogleCloudSecuritycenterV1CustomOutputSpec::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1CustomOutputSpec');
