<?php


namespace Google\Service\ServiceUsage;

class ConsumerPolicy extends \Google\Collection
{
  protected $collection_key = 'enableRules';
  
  public $annotations;
  protected $enableRulesType = EnableRule::class;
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


class_alias(ConsumerPolicy::class, 'Google_Service_ServiceUsage_ConsumerPolicy');
