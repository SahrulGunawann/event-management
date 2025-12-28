<?php


namespace Google\Service\Dataproc;

class KubernetesSoftwareConfig extends \Google\Model
{
  
  public $componentVersion;
  
  public $properties;

  
  public function setComponentVersion($componentVersion)
  {
    $this->componentVersion = $componentVersion;
  }
  
  public function getComponentVersion()
  {
    return $this->componentVersion;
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


class_alias(KubernetesSoftwareConfig::class, 'Google_Service_Dataproc_KubernetesSoftwareConfig');
