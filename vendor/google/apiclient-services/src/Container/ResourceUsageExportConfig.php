<?php


namespace Google\Service\Container;

class ResourceUsageExportConfig extends \Google\Model
{
  protected $bigqueryDestinationType = BigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  protected $consumptionMeteringConfigType = ConsumptionMeteringConfig::class;
  protected $consumptionMeteringConfigDataType = '';
  
  public $enableNetworkEgressMetering;

  
  public function setBigqueryDestination(BigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setConsumptionMeteringConfig(ConsumptionMeteringConfig $consumptionMeteringConfig)
  {
    $this->consumptionMeteringConfig = $consumptionMeteringConfig;
  }
  
  public function getConsumptionMeteringConfig()
  {
    return $this->consumptionMeteringConfig;
  }
  
  public function setEnableNetworkEgressMetering($enableNetworkEgressMetering)
  {
    $this->enableNetworkEgressMetering = $enableNetworkEgressMetering;
  }
  
  public function getEnableNetworkEgressMetering()
  {
    return $this->enableNetworkEgressMetering;
  }
}


class_alias(ResourceUsageExportConfig::class, 'Google_Service_Container_ResourceUsageExportConfig');
