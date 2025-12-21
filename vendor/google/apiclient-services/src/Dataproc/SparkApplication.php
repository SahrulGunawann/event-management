<?php


namespace Google\Service\Dataproc;

class SparkApplication extends \Google\Model
{
  protected $applicationType = ApplicationInfo::class;
  protected $applicationDataType = '';
  
  public $name;

  
  public function setApplication(ApplicationInfo $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(SparkApplication::class, 'Google_Service_Dataproc_SparkApplication');
