<?php


namespace Google\Service\ToolResults;

class ProjectSettings extends \Google\Model
{
  
  public $defaultBucket;
  
  public $name;

  
  public function setDefaultBucket($defaultBucket)
  {
    $this->defaultBucket = $defaultBucket;
  }
  
  public function getDefaultBucket()
  {
    return $this->defaultBucket;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ProjectSettings::class, 'Google_Service_ToolResults_ProjectSettings');
