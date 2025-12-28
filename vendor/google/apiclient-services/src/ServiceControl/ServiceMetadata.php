<?php


namespace Google\Service\ServiceControl;

class ServiceMetadata extends \Google\Model
{
  
  public $jobMetadata;
  
  public $principalSubject;
  
  public $serviceDomain;

  
  public function setJobMetadata($jobMetadata)
  {
    $this->jobMetadata = $jobMetadata;
  }
  
  public function getJobMetadata()
  {
    return $this->jobMetadata;
  }
  
  public function setPrincipalSubject($principalSubject)
  {
    $this->principalSubject = $principalSubject;
  }
  
  public function getPrincipalSubject()
  {
    return $this->principalSubject;
  }
  
  public function setServiceDomain($serviceDomain)
  {
    $this->serviceDomain = $serviceDomain;
  }
  
  public function getServiceDomain()
  {
    return $this->serviceDomain;
  }
}


class_alias(ServiceMetadata::class, 'Google_Service_ServiceControl_ServiceMetadata');
