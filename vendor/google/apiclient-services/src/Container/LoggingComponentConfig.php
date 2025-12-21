<?php


namespace Google\Service\Container;

class LoggingComponentConfig extends \Google\Collection
{
  protected $collection_key = 'enableComponents';
  
  public $enableComponents;

  
  public function setEnableComponents($enableComponents)
  {
    $this->enableComponents = $enableComponents;
  }
  
  public function getEnableComponents()
  {
    return $this->enableComponents;
  }
}


class_alias(LoggingComponentConfig::class, 'Google_Service_Container_LoggingComponentConfig');
