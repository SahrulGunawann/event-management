<?php


namespace Google\Service\SaaSServiceManagement;

class Tenant extends \Google\Model
{
  
  public $annotations;
  
  public $consumerResource;
  
  public $createTime;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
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
  
  public function setConsumerResource($consumerResource)
  {
    $this->consumerResource = $consumerResource;
  }
  
  public function getConsumerResource()
  {
    return $this->consumerResource;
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


class_alias(Tenant::class, 'Google_Service_SaaSServiceManagement_Tenant');
