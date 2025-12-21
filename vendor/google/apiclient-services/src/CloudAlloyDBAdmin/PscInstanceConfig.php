<?php


namespace Google\Service\CloudAlloyDBAdmin;

class PscInstanceConfig extends \Google\Collection
{
  protected $collection_key = 'pscInterfaceConfigs';
  
  public $allowedConsumerProjects;
  protected $pscAutoConnectionsType = PscAutoConnectionConfig::class;
  protected $pscAutoConnectionsDataType = 'array';
  
  public $pscDnsName;
  protected $pscInterfaceConfigsType = PscInterfaceConfig::class;
  protected $pscInterfaceConfigsDataType = 'array';
  
  public $serviceAttachmentLink;

  
  public function setAllowedConsumerProjects($allowedConsumerProjects)
  {
    $this->allowedConsumerProjects = $allowedConsumerProjects;
  }
  
  public function getAllowedConsumerProjects()
  {
    return $this->allowedConsumerProjects;
  }
  
  public function setPscAutoConnections($pscAutoConnections)
  {
    $this->pscAutoConnections = $pscAutoConnections;
  }
  
  public function getPscAutoConnections()
  {
    return $this->pscAutoConnections;
  }
  
  public function setPscDnsName($pscDnsName)
  {
    $this->pscDnsName = $pscDnsName;
  }
  
  public function getPscDnsName()
  {
    return $this->pscDnsName;
  }
  
  public function setPscInterfaceConfigs($pscInterfaceConfigs)
  {
    $this->pscInterfaceConfigs = $pscInterfaceConfigs;
  }
  
  public function getPscInterfaceConfigs()
  {
    return $this->pscInterfaceConfigs;
  }
  
  public function setServiceAttachmentLink($serviceAttachmentLink)
  {
    $this->serviceAttachmentLink = $serviceAttachmentLink;
  }
  
  public function getServiceAttachmentLink()
  {
    return $this->serviceAttachmentLink;
  }
}


class_alias(PscInstanceConfig::class, 'Google_Service_CloudAlloyDBAdmin_PscInstanceConfig');
