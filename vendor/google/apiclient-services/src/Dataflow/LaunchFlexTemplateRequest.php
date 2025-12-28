<?php


namespace Google\Service\Dataflow;

class LaunchFlexTemplateRequest extends \Google\Model
{
  protected $launchParameterType = LaunchFlexTemplateParameter::class;
  protected $launchParameterDataType = '';
  
  public $validateOnly;

  
  public function setLaunchParameter(LaunchFlexTemplateParameter $launchParameter)
  {
    $this->launchParameter = $launchParameter;
  }
  
  public function getLaunchParameter()
  {
    return $this->launchParameter;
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


class_alias(LaunchFlexTemplateRequest::class, 'Google_Service_Dataflow_LaunchFlexTemplateRequest');
