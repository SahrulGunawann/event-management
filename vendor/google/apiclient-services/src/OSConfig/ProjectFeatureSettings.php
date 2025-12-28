<?php


namespace Google\Service\OSConfig;

class ProjectFeatureSettings extends \Google\Model
{
  
  public $name;
  
  public $patchAndConfigFeatureSet;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPatchAndConfigFeatureSet($patchAndConfigFeatureSet)
  {
    $this->patchAndConfigFeatureSet = $patchAndConfigFeatureSet;
  }
  
  public function getPatchAndConfigFeatureSet()
  {
    return $this->patchAndConfigFeatureSet;
  }
}


class_alias(ProjectFeatureSettings::class, 'Google_Service_OSConfig_ProjectFeatureSettings');
