<?php


namespace Google\Service\Container;

class MonitoringConfig extends \Google\Model
{
  protected $advancedDatapathObservabilityConfigType = AdvancedDatapathObservabilityConfig::class;
  protected $advancedDatapathObservabilityConfigDataType = '';
  protected $componentConfigType = MonitoringComponentConfig::class;
  protected $componentConfigDataType = '';
  protected $managedPrometheusConfigType = ManagedPrometheusConfig::class;
  protected $managedPrometheusConfigDataType = '';

  
  public function setAdvancedDatapathObservabilityConfig(AdvancedDatapathObservabilityConfig $advancedDatapathObservabilityConfig)
  {
    $this->advancedDatapathObservabilityConfig = $advancedDatapathObservabilityConfig;
  }
  
  public function getAdvancedDatapathObservabilityConfig()
  {
    return $this->advancedDatapathObservabilityConfig;
  }
  
  public function setComponentConfig(MonitoringComponentConfig $componentConfig)
  {
    $this->componentConfig = $componentConfig;
  }
  
  public function getComponentConfig()
  {
    return $this->componentConfig;
  }
  
  public function setManagedPrometheusConfig(ManagedPrometheusConfig $managedPrometheusConfig)
  {
    $this->managedPrometheusConfig = $managedPrometheusConfig;
  }
  
  public function getManagedPrometheusConfig()
  {
    return $this->managedPrometheusConfig;
  }
}


class_alias(MonitoringConfig::class, 'Google_Service_Container_MonitoringConfig');
