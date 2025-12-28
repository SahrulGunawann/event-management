<?php


namespace Google\Service\Compute;

class InstanceGroupManagerAllInstancesConfig extends \Google\Model
{
  protected $propertiesType = InstancePropertiesPatch::class;
  protected $propertiesDataType = '';

  
  public function setProperties(InstancePropertiesPatch $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(InstanceGroupManagerAllInstancesConfig::class, 'Google_Service_Compute_InstanceGroupManagerAllInstancesConfig');
