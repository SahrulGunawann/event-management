<?php


namespace Google\Service\ServiceNetworking;

class ConsumerConfig extends \Google\Collection
{
  protected $collection_key = 'usedIpRanges';
  protected $cloudsqlConfigsType = CloudSQLConfig::class;
  protected $cloudsqlConfigsDataType = 'array';
  
  public $consumerExportCustomRoutes;
  
  public $consumerExportSubnetRoutesWithPublicIp;
  
  public $consumerImportCustomRoutes;
  
  public $consumerImportSubnetRoutesWithPublicIp;
  
  public $producerExportCustomRoutes;
  
  public $producerExportSubnetRoutesWithPublicIp;
  
  public $producerImportCustomRoutes;
  
  public $producerImportSubnetRoutesWithPublicIp;
  
  public $producerNetwork;
  protected $reservedRangesType = GoogleCloudServicenetworkingV1ConsumerConfigReservedRange::class;
  protected $reservedRangesDataType = 'array';
  
  public $usedIpRanges;
  
  public $vpcScReferenceArchitectureEnabled;

  
  public function setCloudsqlConfigs($cloudsqlConfigs)
  {
    $this->cloudsqlConfigs = $cloudsqlConfigs;
  }
  
  public function getCloudsqlConfigs()
  {
    return $this->cloudsqlConfigs;
  }
  
  public function setConsumerExportCustomRoutes($consumerExportCustomRoutes)
  {
    $this->consumerExportCustomRoutes = $consumerExportCustomRoutes;
  }
  
  public function getConsumerExportCustomRoutes()
  {
    return $this->consumerExportCustomRoutes;
  }
  
  public function setConsumerExportSubnetRoutesWithPublicIp($consumerExportSubnetRoutesWithPublicIp)
  {
    $this->consumerExportSubnetRoutesWithPublicIp = $consumerExportSubnetRoutesWithPublicIp;
  }
  
  public function getConsumerExportSubnetRoutesWithPublicIp()
  {
    return $this->consumerExportSubnetRoutesWithPublicIp;
  }
  
  public function setConsumerImportCustomRoutes($consumerImportCustomRoutes)
  {
    $this->consumerImportCustomRoutes = $consumerImportCustomRoutes;
  }
  
  public function getConsumerImportCustomRoutes()
  {
    return $this->consumerImportCustomRoutes;
  }
  
  public function setConsumerImportSubnetRoutesWithPublicIp($consumerImportSubnetRoutesWithPublicIp)
  {
    $this->consumerImportSubnetRoutesWithPublicIp = $consumerImportSubnetRoutesWithPublicIp;
  }
  
  public function getConsumerImportSubnetRoutesWithPublicIp()
  {
    return $this->consumerImportSubnetRoutesWithPublicIp;
  }
  
  public function setProducerExportCustomRoutes($producerExportCustomRoutes)
  {
    $this->producerExportCustomRoutes = $producerExportCustomRoutes;
  }
  
  public function getProducerExportCustomRoutes()
  {
    return $this->producerExportCustomRoutes;
  }
  
  public function setProducerExportSubnetRoutesWithPublicIp($producerExportSubnetRoutesWithPublicIp)
  {
    $this->producerExportSubnetRoutesWithPublicIp = $producerExportSubnetRoutesWithPublicIp;
  }
  
  public function getProducerExportSubnetRoutesWithPublicIp()
  {
    return $this->producerExportSubnetRoutesWithPublicIp;
  }
  
  public function setProducerImportCustomRoutes($producerImportCustomRoutes)
  {
    $this->producerImportCustomRoutes = $producerImportCustomRoutes;
  }
  
  public function getProducerImportCustomRoutes()
  {
    return $this->producerImportCustomRoutes;
  }
  
  public function setProducerImportSubnetRoutesWithPublicIp($producerImportSubnetRoutesWithPublicIp)
  {
    $this->producerImportSubnetRoutesWithPublicIp = $producerImportSubnetRoutesWithPublicIp;
  }
  
  public function getProducerImportSubnetRoutesWithPublicIp()
  {
    return $this->producerImportSubnetRoutesWithPublicIp;
  }
  
  public function setProducerNetwork($producerNetwork)
  {
    $this->producerNetwork = $producerNetwork;
  }
  
  public function getProducerNetwork()
  {
    return $this->producerNetwork;
  }
  
  public function setReservedRanges($reservedRanges)
  {
    $this->reservedRanges = $reservedRanges;
  }
  
  public function getReservedRanges()
  {
    return $this->reservedRanges;
  }
  
  public function setUsedIpRanges($usedIpRanges)
  {
    $this->usedIpRanges = $usedIpRanges;
  }
  
  public function getUsedIpRanges()
  {
    return $this->usedIpRanges;
  }
  
  public function setVpcScReferenceArchitectureEnabled($vpcScReferenceArchitectureEnabled)
  {
    $this->vpcScReferenceArchitectureEnabled = $vpcScReferenceArchitectureEnabled;
  }
  
  public function getVpcScReferenceArchitectureEnabled()
  {
    return $this->vpcScReferenceArchitectureEnabled;
  }
}


class_alias(ConsumerConfig::class, 'Google_Service_ServiceNetworking_ConsumerConfig');
