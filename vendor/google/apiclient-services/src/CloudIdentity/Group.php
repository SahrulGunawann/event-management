<?php


namespace Google\Service\CloudIdentity;

class Group extends \Google\Collection
{
  protected $collection_key = 'additionalGroupKeys';
  protected $additionalGroupKeysType = EntityKey::class;
  protected $additionalGroupKeysDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $dynamicGroupMetadataType = DynamicGroupMetadata::class;
  protected $dynamicGroupMetadataDataType = '';
  protected $groupKeyType = EntityKey::class;
  protected $groupKeyDataType = '';
  
  public $labels;
  
  public $name;
  
  public $parent;
  
  public $updateTime;

  
  public function setAdditionalGroupKeys($additionalGroupKeys)
  {
    $this->additionalGroupKeys = $additionalGroupKeys;
  }
  
  public function getAdditionalGroupKeys()
  {
    return $this->additionalGroupKeys;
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
  
  public function setDynamicGroupMetadata(DynamicGroupMetadata $dynamicGroupMetadata)
  {
    $this->dynamicGroupMetadata = $dynamicGroupMetadata;
  }
  
  public function getDynamicGroupMetadata()
  {
    return $this->dynamicGroupMetadata;
  }
  
  public function setGroupKey(EntityKey $groupKey)
  {
    $this->groupKey = $groupKey;
  }
  
  public function getGroupKey()
  {
    return $this->groupKey;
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
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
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


class_alias(Group::class, 'Google_Service_CloudIdentity_Group');
