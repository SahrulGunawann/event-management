<?php


namespace Google\Service\CloudDeploy;

class DeliveryPipeline extends \Google\Model
{
  
  public $annotations;
  protected $conditionType = PipelineCondition::class;
  protected $conditionDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $serialPipelineType = SerialPipeline::class;
  protected $serialPipelineDataType = '';
  
  public $suspended;
  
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
  
  public function setCondition(PipelineCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setSerialPipeline(SerialPipeline $serialPipeline)
  {
    $this->serialPipeline = $serialPipeline;
  }
  
  public function getSerialPipeline()
  {
    return $this->serialPipeline;
  }
  
  public function setSuspended($suspended)
  {
    $this->suspended = $suspended;
  }
  
  public function getSuspended()
  {
    return $this->suspended;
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


class_alias(DeliveryPipeline::class, 'Google_Service_CloudDeploy_DeliveryPipeline');
