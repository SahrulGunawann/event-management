<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV1Service extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ENABLED = 'ENABLED';
  protected $configType = GoogleApiServiceusageV1ServiceConfig::class;
  protected $configDataType = '';
  
  public $name;
  
  public $parent;
  
  public $state;

  
  public function setConfig(GoogleApiServiceusageV1ServiceConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleApiServiceusageV1Service::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV1Service');
