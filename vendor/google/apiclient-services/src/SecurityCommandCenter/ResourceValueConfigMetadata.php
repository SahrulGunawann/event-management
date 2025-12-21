<?php


namespace Google\Service\SecurityCommandCenter;

class ResourceValueConfigMetadata extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ResourceValueConfigMetadata::class, 'Google_Service_SecurityCommandCenter_ResourceValueConfigMetadata');
