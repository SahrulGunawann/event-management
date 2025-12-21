<?php


namespace Google\Service\ApiKeysService;

class V2Key extends \Google\Model
{
  
  public $annotations;
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $etag;
  
  public $keyString;
  
  public $name;
  protected $restrictionsType = V2Restrictions::class;
  protected $restrictionsDataType = '';
  
  public $serviceAccountEmail;
  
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
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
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
  
  public function setKeyString($keyString)
  {
    $this->keyString = $keyString;
  }
  
  public function getKeyString()
  {
    return $this->keyString;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestrictions(V2Restrictions $restrictions)
  {
    $this->restrictions = $restrictions;
  }
  
  public function getRestrictions()
  {
    return $this->restrictions;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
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


class_alias(V2Key::class, 'Google_Service_ApiKeysService_V2Key');
