<?php


namespace Google\Service\CloudTrace;

class Module extends \Google\Model
{
  protected $buildIdType = TruncatableString::class;
  protected $buildIdDataType = '';
  protected $moduleType = TruncatableString::class;
  protected $moduleDataType = '';

  
  public function setBuildId(TruncatableString $buildId)
  {
    $this->buildId = $buildId;
  }
  
  public function getBuildId()
  {
    return $this->buildId;
  }
  
  public function setModule(TruncatableString $module)
  {
    $this->module = $module;
  }
  
  public function getModule()
  {
    return $this->module;
  }
}


class_alias(Module::class, 'Google_Service_CloudTrace_Module');
