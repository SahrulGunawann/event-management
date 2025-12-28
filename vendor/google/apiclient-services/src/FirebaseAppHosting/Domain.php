<?php


namespace Google\Service\FirebaseAppHosting;

class Domain extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_DEFAULT = 'DEFAULT';
  
  public const TYPE_CUSTOM = 'CUSTOM';
  
  public $annotations;
  
  public $createTime;
  protected $customDomainStatusType = CustomDomainStatus::class;
  protected $customDomainStatusDataType = '';
  
  public $deleteTime;
  
  public $disabled;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  protected $serveType = ServingBehavior::class;
  protected $serveDataType = '';
  
  public $type;
  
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
  
  public function setCustomDomainStatus(CustomDomainStatus $customDomainStatus)
  {
    $this->customDomainStatus = $customDomainStatus;
  }
  
  public function getCustomDomainStatus()
  {
    return $this->customDomainStatus;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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
  
  public function setServe(ServingBehavior $serve)
  {
    $this->serve = $serve;
  }
  
  public function getServe()
  {
    return $this->serve;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(Domain::class, 'Google_Service_FirebaseAppHosting_Domain');
