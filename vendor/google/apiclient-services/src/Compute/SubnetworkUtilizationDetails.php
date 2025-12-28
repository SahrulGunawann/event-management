<?php


namespace Google\Service\Compute;

class SubnetworkUtilizationDetails extends \Google\Collection
{
  protected $collection_key = 'ipv4Utilizations';
  protected $externalIpv6InstanceUtilizationType = SubnetworkUtilizationDetailsIPV6Utilization::class;
  protected $externalIpv6InstanceUtilizationDataType = '';
  protected $externalIpv6LbUtilizationType = SubnetworkUtilizationDetailsIPV6Utilization::class;
  protected $externalIpv6LbUtilizationDataType = '';
  protected $internalIpv6UtilizationType = SubnetworkUtilizationDetailsIPV6Utilization::class;
  protected $internalIpv6UtilizationDataType = '';
  protected $ipv4UtilizationsType = SubnetworkUtilizationDetailsIPV4Utilization::class;
  protected $ipv4UtilizationsDataType = 'array';

  
  public function setExternalIpv6InstanceUtilization(SubnetworkUtilizationDetailsIPV6Utilization $externalIpv6InstanceUtilization)
  {
    $this->externalIpv6InstanceUtilization = $externalIpv6InstanceUtilization;
  }
  
  public function getExternalIpv6InstanceUtilization()
  {
    return $this->externalIpv6InstanceUtilization;
  }
  
  public function setExternalIpv6LbUtilization(SubnetworkUtilizationDetailsIPV6Utilization $externalIpv6LbUtilization)
  {
    $this->externalIpv6LbUtilization = $externalIpv6LbUtilization;
  }
  
  public function getExternalIpv6LbUtilization()
  {
    return $this->externalIpv6LbUtilization;
  }
  
  public function setInternalIpv6Utilization(SubnetworkUtilizationDetailsIPV6Utilization $internalIpv6Utilization)
  {
    $this->internalIpv6Utilization = $internalIpv6Utilization;
  }
  
  public function getInternalIpv6Utilization()
  {
    return $this->internalIpv6Utilization;
  }
  
  public function setIpv4Utilizations($ipv4Utilizations)
  {
    $this->ipv4Utilizations = $ipv4Utilizations;
  }
  
  public function getIpv4Utilizations()
  {
    return $this->ipv4Utilizations;
  }
}


class_alias(SubnetworkUtilizationDetails::class, 'Google_Service_Compute_SubnetworkUtilizationDetails');
