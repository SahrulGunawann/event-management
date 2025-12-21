<?php


namespace Google\Service\SaaSServiceManagement;

class UnitKind extends \Google\Collection
{
  protected $collection_key = 'outputVariableMappings';
  
  public $annotations;
  
  public $createTime;
  
  public $defaultRelease;
  protected $dependenciesType = Dependency::class;
  protected $dependenciesDataType = 'array';
  
  public $etag;
  protected $inputVariableMappingsType = VariableMapping::class;
  protected $inputVariableMappingsDataType = 'array';
  
  public $labels;
  
  public $name;
  protected $outputVariableMappingsType = VariableMapping::class;
  protected $outputVariableMappingsDataType = 'array';
  
  public $saas;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefaultRelease($defaultRelease)
  {
    $this->defaultRelease = $defaultRelease;
  }
  
  public function getDefaultRelease()
  {
    return $this->defaultRelease;
  }
  
  public function setDependencies($dependencies)
  {
    $this->dependencies = $dependencies;
  }
  
  public function getDependencies()
  {
    return $this->dependencies;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInputVariableMappings($inputVariableMappings)
  {
    $this->inputVariableMappings = $inputVariableMappings;
  }
  
  public function getInputVariableMappings()
  {
    return $this->inputVariableMappings;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputVariableMappings($outputVariableMappings)
  {
    $this->outputVariableMappings = $outputVariableMappings;
  }
  
  public function getOutputVariableMappings()
  {
    return $this->outputVariableMappings;
  }
  
  public function setSaas($saas)
  {
    $this->saas = $saas;
  }
  
  public function getSaas()
  {
    return $this->saas;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(UnitKind::class, 'Google_Service_SaaSServiceManagement_UnitKind');
