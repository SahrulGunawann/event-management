<?php


namespace Google\Service\FirebaseAppHosting;

class Traffic extends \Google\Model
{
  
  public $annotations;
  
  public $createTime;
  protected $currentType = TrafficSet::class;
  protected $currentDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  protected $rolloutPolicyType = RolloutPolicy::class;
  protected $rolloutPolicyDataType = '';
  protected $targetType = TrafficSet::class;
  protected $targetDataType = '';
  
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
  
  public function setCurrent(TrafficSet $current)
  {
    $this->current = $current;
  }
  
  public function getCurrent()
  {
    return $this->current;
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
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRolloutPolicy(RolloutPolicy $rolloutPolicy)
  {
    $this->rolloutPolicy = $rolloutPolicy;
  }
  
  public function getRolloutPolicy()
  {
    return $this->rolloutPolicy;
  }
  
  public function setTarget(TrafficSet $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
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


class_alias(Traffic::class, 'Google_Service_FirebaseAppHosting_Traffic');
