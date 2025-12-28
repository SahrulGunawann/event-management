<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV2alphaConsumerPolicy extends \Google\Collection
{
  protected $collection_key = 'enableRules';
  
  public $annotations;
  
  public $createTime;
  protected $enableRulesType = GoogleApiServiceusageV2alphaEnableRule::class;
  protected $enableRulesDataType = 'array';
  
  public $etag;
  
  public $name;
  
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
  
  public function setEnableRules($enableRules)
  {
    $this->enableRules = $enableRules;
  }
  
  public function getEnableRules()
  {
    return $this->enableRules;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleApiServiceusageV2alphaConsumerPolicy::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV2alphaConsumerPolicy');
