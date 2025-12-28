<?php


namespace Google\Service\ServiceManagement;

class ManagedService extends \Google\Model
{
  
  public $producerProjectId;
  
  public $serviceName;

  
  public function setProducerProjectId($producerProjectId)
  {
    $this->producerProjectId = $producerProjectId;
  }
  
  public function getProducerProjectId()
  {
    return $this->producerProjectId;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(ManagedService::class, 'Google_Service_ServiceManagement_ManagedService');
