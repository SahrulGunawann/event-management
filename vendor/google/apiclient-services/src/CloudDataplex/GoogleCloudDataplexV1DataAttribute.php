<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataAttribute extends \Google\Model
{
  
  public $attributeCount;
  
  public $createTime;
  protected $dataAccessSpecType = GoogleCloudDataplexV1DataAccessSpec::class;
  protected $dataAccessSpecDataType = '';
  
  public $description;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $parentId;
  protected $resourceAccessSpecType = GoogleCloudDataplexV1ResourceAccessSpec::class;
  protected $resourceAccessSpecDataType = '';
  
  public $uid;
  
  public $updateTime;

  
  public function setAttributeCount($attributeCount)
  {
    $this->attributeCount = $attributeCount;
  }
  
  public function getAttributeCount()
  {
    return $this->attributeCount;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataAccessSpec(GoogleCloudDataplexV1DataAccessSpec $dataAccessSpec)
  {
    $this->dataAccessSpec = $dataAccessSpec;
  }
  
  public function getDataAccessSpec()
  {
    return $this->dataAccessSpec;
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
  
  public function setParentId($parentId)
  {
    $this->parentId = $parentId;
  }
  
  public function getParentId()
  {
    return $this->parentId;
  }
  
  public function setResourceAccessSpec(GoogleCloudDataplexV1ResourceAccessSpec $resourceAccessSpec)
  {
    $this->resourceAccessSpec = $resourceAccessSpec;
  }
  
  public function getResourceAccessSpec()
  {
    return $this->resourceAccessSpec;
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


class_alias(GoogleCloudDataplexV1DataAttribute::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataAttribute');
