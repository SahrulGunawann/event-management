<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance extends \Google\Model
{
  protected $featurePolicyType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicy::class;
  protected $featurePolicyDataType = '';
  public $location;
  public $loggingEnabled;
  public $name;
  public $state;

  
  public function setFeaturePolicy(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicy $featurePolicy)
  {
    $this->featurePolicy = $featurePolicy;
  }
  
  public function getFeaturePolicy()
  {
    return $this->featurePolicy;
  }
  public function setLocation($location)
  {
    $this->location = $location;
  }
  public function getLocation()
  {
    return $this->location;
  }
  public function setLoggingEnabled($loggingEnabled)
  {
    $this->loggingEnabled = $loggingEnabled;
  }
  public function getLoggingEnabled()
  {
    return $this->loggingEnabled;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
  public function setState($state)
  {
    $this->state = $state;
  }
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaInstance');
