<?php


namespace Google\Service\CloudBuild;

class Step extends \Google\Collection
{
  
  public const ON_ERROR_ON_ERROR_TYPE_UNSPECIFIED = 'ON_ERROR_TYPE_UNSPECIFIED';
  
  public const ON_ERROR_STOP_AND_FAIL = 'STOP_AND_FAIL';
  
  public const ON_ERROR_CONTINUE = 'CONTINUE';
  protected $collection_key = 'volumeMounts';
  
  public $args;
  
  public $command;
  protected $envType = EnvVar::class;
  protected $envDataType = 'array';
  
  public $image;
  
  public $name;
  
  public $onError;
  protected $paramsType = Param::class;
  protected $paramsDataType = 'array';
  protected $refType = StepRef::class;
  protected $refDataType = '';
  
  public $script;
  protected $securityContextType = SecurityContext::class;
  protected $securityContextDataType = '';
  
  public $timeout;
  protected $volumeMountsType = VolumeMount::class;
  protected $volumeMountsDataType = 'array';
  
  public $workingDir;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnError($onError)
  {
    $this->onError = $onError;
  }
  
  public function getOnError()
  {
    return $this->onError;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setRef(StepRef $ref)
  {
    $this->ref = $ref;
  }
  
  public function getRef()
  {
    return $this->ref;
  }
  
  public function setScript($script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
  
  public function setSecurityContext(SecurityContext $securityContext)
  {
    $this->securityContext = $securityContext;
  }
  
  public function getSecurityContext()
  {
    return $this->securityContext;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setVolumeMounts($volumeMounts)
  {
    $this->volumeMounts = $volumeMounts;
  }
  
  public function getVolumeMounts()
  {
    return $this->volumeMounts;
  }
  
  public function setWorkingDir($workingDir)
  {
    $this->workingDir = $workingDir;
  }
  
  public function getWorkingDir()
  {
    return $this->workingDir;
  }
}


class_alias(Step::class, 'Google_Service_CloudBuild_Step');
