<?php


namespace Google\Service\SecretManager;

class Secret extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $annotations;
  
  public $createTime;
  protected $customerManagedEncryptionType = CustomerManagedEncryption::class;
  protected $customerManagedEncryptionDataType = '';
  
  public $etag;
  
  public $expireTime;
  
  public $labels;
  
  public $name;
  protected $replicationType = Replication::class;
  protected $replicationDataType = '';
  protected $rotationType = Rotation::class;
  protected $rotationDataType = '';
  
  public $tags;
  protected $topicsType = Topic::class;
  protected $topicsDataType = 'array';
  
  public $ttl;
  
  public $versionAliases;
  
  public $versionDestroyTtl;

  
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
  
  public function setCustomerManagedEncryption(CustomerManagedEncryption $customerManagedEncryption)
  {
    $this->customerManagedEncryption = $customerManagedEncryption;
  }
  
  public function getCustomerManagedEncryption()
  {
    return $this->customerManagedEncryption;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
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
  
  public function setReplication(Replication $replication)
  {
    $this->replication = $replication;
  }
  
  public function getReplication()
  {
    return $this->replication;
  }
  
  public function setRotation(Rotation $rotation)
  {
    $this->rotation = $rotation;
  }
  
  public function getRotation()
  {
    return $this->rotation;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTopics($topics)
  {
    $this->topics = $topics;
  }
  
  public function getTopics()
  {
    return $this->topics;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
  
  public function setVersionAliases($versionAliases)
  {
    $this->versionAliases = $versionAliases;
  }
  
  public function getVersionAliases()
  {
    return $this->versionAliases;
  }
  
  public function setVersionDestroyTtl($versionDestroyTtl)
  {
    $this->versionDestroyTtl = $versionDestroyTtl;
  }
  
  public function getVersionDestroyTtl()
  {
    return $this->versionDestroyTtl;
  }
}


class_alias(Secret::class, 'Google_Service_SecretManager_Secret');
