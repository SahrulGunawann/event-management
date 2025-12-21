<?php


namespace Google\Service\Dataproc;

class SoftwareConfig extends \Google\Collection
{
  protected $collection_key = 'optionalComponents';
  
  public $imageVersion;
  
  public $optionalComponents;
  
  public $properties;

  
  public function setImageVersion($imageVersion)
  {
    $this->imageVersion = $imageVersion;
  }
  
  public function getImageVersion()
  {
    return $this->imageVersion;
  }
  
  public function setOptionalComponents($optionalComponents)
  {
    $this->optionalComponents = $optionalComponents;
  }
  
  public function getOptionalComponents()
  {
    return $this->optionalComponents;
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


class_alias(SoftwareConfig::class, 'Google_Service_Dataproc_SoftwareConfig');
