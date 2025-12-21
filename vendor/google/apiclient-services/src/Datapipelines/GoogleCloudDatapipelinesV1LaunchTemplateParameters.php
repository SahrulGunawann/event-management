<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1LaunchTemplateParameters extends \Google\Model
{
  protected $environmentType = GoogleCloudDatapipelinesV1RuntimeEnvironment::class;
  protected $environmentDataType = '';
  
  public $jobName;
  
  public $parameters;
  
  public $transformNameMapping;
  
  public $update;

  
  public function setEnvironment(GoogleCloudDatapipelinesV1RuntimeEnvironment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setJobName($jobName)
  {
    $this->jobName = $jobName;
  }
  
  public function getJobName()
  {
    return $this->jobName;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setTransformNameMapping($transformNameMapping)
  {
    $this->transformNameMapping = $transformNameMapping;
  }
  
  public function getTransformNameMapping()
  {
    return $this->transformNameMapping;
  }
  
  public function setUpdate($update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
  }
}


class_alias(GoogleCloudDatapipelinesV1LaunchTemplateParameters::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1LaunchTemplateParameters');
