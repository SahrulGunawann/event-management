<?php


namespace Google\Service\SQLAdmin;

class AcquireSsrsLeaseContext extends \Google\Model
{
  
  public $duration;
  
  public $reportDatabase;
  
  public $serviceLogin;
  
  public $setupLogin;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setReportDatabase($reportDatabase)
  {
    $this->reportDatabase = $reportDatabase;
  }
  
  public function getReportDatabase()
  {
    return $this->reportDatabase;
  }
  
  public function setServiceLogin($serviceLogin)
  {
    $this->serviceLogin = $serviceLogin;
  }
  
  public function getServiceLogin()
  {
    return $this->serviceLogin;
  }
  
  public function setSetupLogin($setupLogin)
  {
    $this->setupLogin = $setupLogin;
  }
  
  public function getSetupLogin()
  {
    return $this->setupLogin;
  }
}


class_alias(AcquireSsrsLeaseContext::class, 'Google_Service_SQLAdmin_AcquireSsrsLeaseContext');
