<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EntryType extends \Google\Collection
{
  protected $collection_key = 'typeAliases';
  protected $authorizationType = GoogleCloudDataplexV1EntryTypeAuthorization::class;
  protected $authorizationDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $platform;
  protected $requiredAspectsType = GoogleCloudDataplexV1EntryTypeAspectInfo::class;
  protected $requiredAspectsDataType = 'array';
  
  public $system;
  
  public $typeAliases;
  
  public $uid;
  
  public $updateTime;

  
  public function setAuthorization(GoogleCloudDataplexV1EntryTypeAuthorization $authorization)
  {
    $this->authorization = $authorization;
  }
  
  public function getAuthorization()
  {
    return $this->authorization;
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
  
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  
  public function setRequiredAspects($requiredAspects)
  {
    $this->requiredAspects = $requiredAspects;
  }
  
  public function getRequiredAspects()
  {
    return $this->requiredAspects;
  }
  
  public function setSystem($system)
  {
    $this->system = $system;
  }
  
  public function getSystem()
  {
    return $this->system;
  }
  
  public function setTypeAliases($typeAliases)
  {
    $this->typeAliases = $typeAliases;
  }
  
  public function getTypeAliases()
  {
    return $this->typeAliases;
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


class_alias(GoogleCloudDataplexV1EntryType::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EntryType');
