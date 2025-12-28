<?php


namespace Google\Service\Dataproc;

class AccessSparkApplicationResponse extends \Google\Model
{
  protected $applicationType = ApplicationInfo::class;
  protected $applicationDataType = '';

  
  public function setApplication(ApplicationInfo $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
}


class_alias(AccessSparkApplicationResponse::class, 'Google_Service_Dataproc_AccessSparkApplicationResponse');
