<?php


namespace Google\Service\Dataflow;

class ExecutionStageSummary extends \Google\Collection
{
  
  public const KIND_UNKNOWN_KIND = 'UNKNOWN_KIND';
  
  public const KIND_PAR_DO_KIND = 'PAR_DO_KIND';
  
  public const KIND_GROUP_BY_KEY_KIND = 'GROUP_BY_KEY_KIND';
  
  public const KIND_FLATTEN_KIND = 'FLATTEN_KIND';
  
  public const KIND_READ_KIND = 'READ_KIND';
  
  public const KIND_WRITE_KIND = 'WRITE_KIND';
  
  public const KIND_CONSTANT_KIND = 'CONSTANT_KIND';
  
  public const KIND_SINGLETON_KIND = 'SINGLETON_KIND';
  
  public const KIND_SHUFFLE_KIND = 'SHUFFLE_KIND';
  protected $collection_key = 'prerequisiteStage';
  protected $componentSourceType = ComponentSource::class;
  protected $componentSourceDataType = 'array';
  protected $componentTransformType = ComponentTransform::class;
  protected $componentTransformDataType = 'array';
  
  public $id;
  protected $inputSourceType = StageSource::class;
  protected $inputSourceDataType = 'array';
  
  public $kind;
  
  public $name;
  protected $outputSourceType = StageSource::class;
  protected $outputSourceDataType = 'array';
  
  public $prerequisiteStage;

  
  public function setComponentSource($componentSource)
  {
    $this->componentSource = $componentSource;
  }
  
  public function getComponentSource()
  {
    return $this->componentSource;
  }
  
  public function setComponentTransform($componentTransform)
  {
    $this->componentTransform = $componentTransform;
  }
  
  public function getComponentTransform()
  {
    return $this->componentTransform;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInputSource($inputSource)
  {
    $this->inputSource = $inputSource;
  }
  
  public function getInputSource()
  {
    return $this->inputSource;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOutputSource($outputSource)
  {
    $this->outputSource = $outputSource;
  }
  
  public function getOutputSource()
  {
    return $this->outputSource;
  }
  
  public function setPrerequisiteStage($prerequisiteStage)
  {
    $this->prerequisiteStage = $prerequisiteStage;
  }
  
  public function getPrerequisiteStage()
  {
    return $this->prerequisiteStage;
  }
}


class_alias(ExecutionStageSummary::class, 'Google_Service_Dataflow_ExecutionStageSummary');
