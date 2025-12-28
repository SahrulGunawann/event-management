<?php


namespace Google\Service\Logging;

class AppHub extends \Google\Model
{
  protected $applicationType = AppHubApplication::class;
  protected $applicationDataType = '';
  protected $serviceType = AppHubService::class;
  protected $serviceDataType = '';
  protected $workloadType = AppHubWorkload::class;
  protected $workloadDataType = '';

  
  public function setApplication(AppHubApplication $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setService(AppHubService $service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setWorkload(AppHubWorkload $workload)
  {
    $this->workload = $workload;
  }
  
  public function getWorkload()
  {
    return $this->workload;
  }
}


class_alias(AppHub::class, 'Google_Service_Logging_AppHub');
