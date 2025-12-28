<?php


namespace Google\Service\Container;

class MonitoringComponentConfig extends \Google\Collection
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


class_alias(MonitoringComponentConfig::class, 'Google_Service_Container_MonitoringComponentConfig');
