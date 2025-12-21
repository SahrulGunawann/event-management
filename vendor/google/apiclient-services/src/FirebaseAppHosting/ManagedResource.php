<?php


namespace Google\Service\FirebaseAppHosting;

class ManagedResource extends \Google\Model
{
  protected $runServiceType = RunService::class;
  protected $runServiceDataType = '';

  
  public function setRunService(RunService $runService)
  {
    $this->runService = $runService;
  }
  
  public function getRunService()
  {
    return $this->runService;
  }
}


class_alias(ManagedResource::class, 'Google_Service_FirebaseAppHosting_ManagedResource');
