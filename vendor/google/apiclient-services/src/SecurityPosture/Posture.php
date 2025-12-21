<?php


namespace Google\Service\SecurityPosture;

class Posture extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DEPRECATED = 'DEPRECATED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_ACTIVE = 'ACTIVE';
  protected $collection_key = 'policySets';
  
  public $annotations;
  
  public $categories;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $name;
  protected $policySetsType = PolicySet::class;
  protected $policySetsDataType = 'array';
  
  public $reconciling;
  
  public $revisionId;
  
  public $state;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicySets($policySets)
  {
    $this->policySets = $policySets;
  }
  
  public function getPolicySets()
  {
    return $this->policySets;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(Posture::class, 'Google_Service_SecurityPosture_Posture');
