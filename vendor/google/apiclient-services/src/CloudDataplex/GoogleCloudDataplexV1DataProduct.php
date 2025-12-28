<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProduct extends \Google\Collection
{
  protected $collection_key = 'ownerEmails';
  protected $accessGroupsType = GoogleCloudDataplexV1DataProductAccessGroup::class;
  protected $accessGroupsDataType = 'map';
  
  public $assetCount;
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $etag;
  
  public $icon;
  
  public $labels;
  
  public $name;
  
  public $ownerEmails;
  
  public $uid;
  
  public $updateTime;

  
  public function setAccessGroups($accessGroups)
  {
    $this->accessGroups = $accessGroups;
  }
  
  public function getAccessGroups()
  {
    return $this->accessGroups;
  }
  
  public function setAssetCount($assetCount)
  {
    $this->assetCount = $assetCount;
  }
  
  public function getAssetCount()
  {
    return $this->assetCount;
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
  
  public function setIcon($icon)
  {
    $this->icon = $icon;
  }
  
  public function getIcon()
  {
    return $this->icon;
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
  
  public function setOwnerEmails($ownerEmails)
  {
    $this->ownerEmails = $ownerEmails;
  }
  
  public function getOwnerEmails()
  {
    return $this->ownerEmails;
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


class_alias(GoogleCloudDataplexV1DataProduct::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProduct');
