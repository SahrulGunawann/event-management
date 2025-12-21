<?php


namespace Google\Service\OSConfig;

class OSPolicyResourcePackageResourceMSI extends \Google\Collection
{
  protected $collection_key = 'properties';
  
  public $properties;
  protected $sourceType = OSPolicyResourceFile::class;
  protected $sourceDataType = '';

  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setSource(OSPolicyResourceFile $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(OSPolicyResourcePackageResourceMSI::class, 'Google_Service_OSConfig_OSPolicyResourcePackageResourceMSI');
