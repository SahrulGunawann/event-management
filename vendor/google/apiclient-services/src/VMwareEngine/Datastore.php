<?php


namespace Google\Service\VMwareEngine;

class Datastore extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  protected $collection_key = 'clusters';
  
  public $clusters;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $name;
  protected $nfsDatastoreType = NfsDatastore::class;
  protected $nfsDatastoreDataType = '';
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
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
  
  public function setNfsDatastore(NfsDatastore $nfsDatastore)
  {
    $this->nfsDatastore = $nfsDatastore;
  }
  
  public function getNfsDatastore()
  {
    return $this->nfsDatastore;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(Datastore::class, 'Google_Service_VMwareEngine_Datastore');
