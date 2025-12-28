<?php


namespace Google\Service\Appengine;

class ProjectsMetadata extends \Google\Collection
{
  
  public const CONSUMER_PROJECT_STATE_UNKNOWN_STATE = 'UNKNOWN_STATE';
  
  public const CONSUMER_PROJECT_STATE_ON = 'ON';
  
  public const CONSUMER_PROJECT_STATE_OFF = 'OFF';
  
  public const CONSUMER_PROJECT_STATE_DELETED = 'DELETED';
  protected $collection_key = 'gceTag';
  
  public $consumerProjectId;
  
  public $consumerProjectNumber;
  
  public $consumerProjectState;
  protected $gceTagType = GceTag::class;
  protected $gceTagDataType = 'array';
  
  public $p4ServiceAccount;
  
  public $producerProjectId;
  
  public $producerProjectNumber;
  
  public $tenantProjectId;
  
  public $tenantProjectNumber;

  
  public function setConsumerProjectId($consumerProjectId)
  {
    $this->consumerProjectId = $consumerProjectId;
  }
  
  public function getConsumerProjectId()
  {
    return $this->consumerProjectId;
  }
  
  public function setConsumerProjectNumber($consumerProjectNumber)
  {
    $this->consumerProjectNumber = $consumerProjectNumber;
  }
  
  public function getConsumerProjectNumber()
  {
    return $this->consumerProjectNumber;
  }
  
  public function setConsumerProjectState($consumerProjectState)
  {
    $this->consumerProjectState = $consumerProjectState;
  }
  
  public function getConsumerProjectState()
  {
    return $this->consumerProjectState;
  }
  
  public function setGceTag($gceTag)
  {
    $this->gceTag = $gceTag;
  }
  
  public function getGceTag()
  {
    return $this->gceTag;
  }
  
  public function setP4ServiceAccount($p4ServiceAccount)
  {
    $this->p4ServiceAccount = $p4ServiceAccount;
  }
  
  public function getP4ServiceAccount()
  {
    return $this->p4ServiceAccount;
  }
  
  public function setProducerProjectId($producerProjectId)
  {
    $this->producerProjectId = $producerProjectId;
  }
  
  public function getProducerProjectId()
  {
    return $this->producerProjectId;
  }
  
  public function setProducerProjectNumber($producerProjectNumber)
  {
    $this->producerProjectNumber = $producerProjectNumber;
  }
  
  public function getProducerProjectNumber()
  {
    return $this->producerProjectNumber;
  }
  
  public function setTenantProjectId($tenantProjectId)
  {
    $this->tenantProjectId = $tenantProjectId;
  }
  
  public function getTenantProjectId()
  {
    return $this->tenantProjectId;
  }
  
  public function setTenantProjectNumber($tenantProjectNumber)
  {
    $this->tenantProjectNumber = $tenantProjectNumber;
  }
  
  public function getTenantProjectNumber()
  {
    return $this->tenantProjectNumber;
  }
}


class_alias(ProjectsMetadata::class, 'Google_Service_Appengine_ProjectsMetadata');
