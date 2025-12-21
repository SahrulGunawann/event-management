<?php


namespace Google\Service\SQLAdmin;

class PscConfig extends \Google\Collection
{
  protected $collection_key = 'pscAutoConnections';
  
  public $allowedConsumerProjects;
  
  public $networkAttachmentUri;
  protected $pscAutoConnectionsType = PscAutoConnectionConfig::class;
  protected $pscAutoConnectionsDataType = 'array';
  
  public $pscEnabled;

  
  public function setAllowedConsumerProjects($allowedConsumerProjects)
  {
    $this->allowedConsumerProjects = $allowedConsumerProjects;
  }
  
  public function getAllowedConsumerProjects()
  {
    return $this->allowedConsumerProjects;
  }
  
  public function setNetworkAttachmentUri($networkAttachmentUri)
  {
    $this->networkAttachmentUri = $networkAttachmentUri;
  }
  
  public function getNetworkAttachmentUri()
  {
    return $this->networkAttachmentUri;
  }
  
  public function setPscAutoConnections($pscAutoConnections)
  {
    $this->pscAutoConnections = $pscAutoConnections;
  }
  
  public function getPscAutoConnections()
  {
    return $this->pscAutoConnections;
  }
  
  public function setPscEnabled($pscEnabled)
  {
    $this->pscEnabled = $pscEnabled;
  }
  
  public function getPscEnabled()
  {
    return $this->pscEnabled;
  }
}


class_alias(PscConfig::class, 'Google_Service_SQLAdmin_PscConfig');
