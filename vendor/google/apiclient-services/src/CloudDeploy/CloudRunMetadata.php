<?php


namespace Google\Service\CloudDeploy;

class CloudRunMetadata extends \Google\Collection
{
  protected $collection_key = 'serviceUrls';
  
  public $job;
  
  public $revision;
  
  public $service;
  
  public $serviceUrls;

  
  public function setJob($job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setServiceUrls($serviceUrls)
  {
    $this->serviceUrls = $serviceUrls;
  }
  
  public function getServiceUrls()
  {
    return $this->serviceUrls;
  }
}


class_alias(CloudRunMetadata::class, 'Google_Service_CloudDeploy_CloudRunMetadata');
