<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Process extends \Google\Collection
{
  protected $collection_key = 'libraries';
  
  public $args;
  
  public $argumentsTruncated;
  protected $binaryType = GoogleCloudSecuritycenterV2File::class;
  protected $binaryDataType = '';
  protected $envVariablesType = GoogleCloudSecuritycenterV2EnvironmentVariable::class;
  protected $envVariablesDataType = 'array';
  
  public $envVariablesTruncated;
  protected $librariesType = GoogleCloudSecuritycenterV2File::class;
  protected $librariesDataType = 'array';
  
  public $name;
  
  public $parentPid;
  
  public $pid;
  protected $scriptType = GoogleCloudSecuritycenterV2File::class;
  protected $scriptDataType = '';
  
  public $userId;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setArgumentsTruncated($argumentsTruncated)
  {
    $this->argumentsTruncated = $argumentsTruncated;
  }
  
  public function getArgumentsTruncated()
  {
    return $this->argumentsTruncated;
  }
  
  public function setBinary(GoogleCloudSecuritycenterV2File $binary)
  {
    $this->binary = $binary;
  }
  
  public function getBinary()
  {
    return $this->binary;
  }
  
  public function setEnvVariables($envVariables)
  {
    $this->envVariables = $envVariables;
  }
  
  public function getEnvVariables()
  {
    return $this->envVariables;
  }
  
  public function setEnvVariablesTruncated($envVariablesTruncated)
  {
    $this->envVariablesTruncated = $envVariablesTruncated;
  }
  
  public function getEnvVariablesTruncated()
  {
    return $this->envVariablesTruncated;
  }
  
  public function setLibraries($libraries)
  {
    $this->libraries = $libraries;
  }
  
  public function getLibraries()
  {
    return $this->libraries;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentPid($parentPid)
  {
    $this->parentPid = $parentPid;
  }
  
  public function getParentPid()
  {
    return $this->parentPid;
  }
  
  public function setPid($pid)
  {
    $this->pid = $pid;
  }
  
  public function getPid()
  {
    return $this->pid;
  }
  
  public function setScript(GoogleCloudSecuritycenterV2File $script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleCloudSecuritycenterV2Process::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Process');
