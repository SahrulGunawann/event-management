<?php


namespace Google\Service\SecurityPosture;

class PostureDeployment extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATE_FAILED = 'CREATE_FAILED';
  
  public const STATE_UPDATE_FAILED = 'UPDATE_FAILED';
  
  public const STATE_DELETE_FAILED = 'DELETE_FAILED';
  protected $collection_key = 'categories';
  
  public $annotations;
  
  public $categories;
  
  public $createTime;
  
  public $description;
  
  public $desiredPostureId;
  
  public $desiredPostureRevisionId;
  
  public $etag;
  
  public $failureMessage;
  
  public $name;
  
  public $postureId;
  
  public $postureRevisionId;
  
  public $reconciling;
  
  public $state;
  
  public $targetResource;
  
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
  
  public function setDesiredPostureId($desiredPostureId)
  {
    $this->desiredPostureId = $desiredPostureId;
  }
  
  public function getDesiredPostureId()
  {
    return $this->desiredPostureId;
  }
  
  public function setDesiredPostureRevisionId($desiredPostureRevisionId)
  {
    $this->desiredPostureRevisionId = $desiredPostureRevisionId;
  }
  
  public function getDesiredPostureRevisionId()
  {
    return $this->desiredPostureRevisionId;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFailureMessage($failureMessage)
  {
    $this->failureMessage = $failureMessage;
  }
  
  public function getFailureMessage()
  {
    return $this->failureMessage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPostureId($postureId)
  {
    $this->postureId = $postureId;
  }
  
  public function getPostureId()
  {
    return $this->postureId;
  }
  
  public function setPostureRevisionId($postureRevisionId)
  {
    $this->postureRevisionId = $postureRevisionId;
  }
  
  public function getPostureRevisionId()
  {
    return $this->postureRevisionId;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetResource($targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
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


class_alias(PostureDeployment::class, 'Google_Service_SecurityPosture_PostureDeployment');
