<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataTaxonomy extends \Google\Model
{
  
  public $attributeCount;
  
  public $classCount;
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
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
  
  public function setClassCount($classCount)
  {
    $this->classCount = $classCount;
  }
  
  public function getClassCount()
  {
    return $this->classCount;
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


class_alias(GoogleCloudDataplexV1DataTaxonomy::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataTaxonomy');
