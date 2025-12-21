<?php


namespace Google\Service\TrafficDirectorService;

class TypedExtensionConfig extends \Google\Model
{
  
  public $name;
  
  public $typedConfig;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTypedConfig($typedConfig)
  {
    $this->typedConfig = $typedConfig;
  }
  
  public function getTypedConfig()
  {
    return $this->typedConfig;
  }
}


class_alias(TypedExtensionConfig::class, 'Google_Service_TrafficDirectorService_TypedExtensionConfig');
