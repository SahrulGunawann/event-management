<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1LaunchTemplateRequest extends \Google\Model
{
  
  public $gcsPath;
  protected $launchParametersType = GoogleCloudDatapipelinesV1LaunchTemplateParameters::class;
  protected $launchParametersDataType = '';
  
  public $location;
  
  public $projectId;
  
  public $validateOnly;

  
  public function setGcsPath($gcsPath)
  {
    $this->gcsPath = $gcsPath;
  }
  
  public function getGcsPath()
  {
    return $this->gcsPath;
  }
  
  public function setLaunchParameters(GoogleCloudDatapipelinesV1LaunchTemplateParameters $launchParameters)
  {
    $this->launchParameters = $launchParameters;
  }
  
  public function getLaunchParameters()
  {
    return $this->launchParameters;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(GoogleCloudDatapipelinesV1LaunchTemplateRequest::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1LaunchTemplateRequest');
