<?php


namespace Google\Service\SaaSServiceManagement;

class Release extends \Google\Collection
{
  protected $collection_key = 'outputVariables';
  
  public $annotations;
  protected $blueprintType = Blueprint::class;
  protected $blueprintDataType = '';
  
  public $createTime;
  
  public $etag;
  protected $inputVariableDefaultsType = UnitVariable::class;
  protected $inputVariableDefaultsDataType = 'array';
  protected $inputVariablesType = UnitVariable::class;
  protected $inputVariablesDataType = 'array';
  
  public $labels;
  
  public $name;
  protected $outputVariablesType = UnitVariable::class;
  protected $outputVariablesDataType = 'array';
  protected $releaseRequirementsType = ReleaseRequirements::class;
  protected $releaseRequirementsDataType = '';
  
  public $uid;
  
  public $unitKind;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBlueprint(Blueprint $blueprint)
  {
    $this->blueprint = $blueprint;
  }
  
  public function getBlueprint()
  {
    return $this->blueprint;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInputVariableDefaults($inputVariableDefaults)
  {
    $this->inputVariableDefaults = $inputVariableDefaults;
  }
  
  public function getInputVariableDefaults()
  {
    return $this->inputVariableDefaults;
  }
  
  public function setInputVariables($inputVariables)
  {
    $this->inputVariables = $inputVariables;
  }
  
  public function getInputVariables()
  {
    return $this->inputVariables;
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
  
  public function setOutputVariables($outputVariables)
  {
    $this->outputVariables = $outputVariables;
  }
  
  public function getOutputVariables()
  {
    return $this->outputVariables;
  }
  
  public function setReleaseRequirements(ReleaseRequirements $releaseRequirements)
  {
    $this->releaseRequirements = $releaseRequirements;
  }
  
  public function getReleaseRequirements()
  {
    return $this->releaseRequirements;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUnitKind($unitKind)
  {
    $this->unitKind = $unitKind;
  }
  
  public function getUnitKind()
  {
    return $this->unitKind;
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


class_alias(Release::class, 'Google_Service_SaaSServiceManagement_Release');
