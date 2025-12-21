<?php


namespace Google\Service\Container;

class LoggingConfig extends \Google\Model
{
  protected $componentConfigType = LoggingComponentConfig::class;
  protected $componentConfigDataType = '';

  
  public function setComponentConfig(LoggingComponentConfig $componentConfig)
  {
    $this->componentConfig = $componentConfig;
  }
  
  public function getComponentConfig()
  {
    return $this->componentConfig;
  }
}


class_alias(LoggingConfig::class, 'Google_Service_Container_LoggingConfig');
