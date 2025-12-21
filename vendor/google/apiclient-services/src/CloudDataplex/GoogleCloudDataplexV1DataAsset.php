<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataAsset extends \Google\Model
{
  protected $accessGroupConfigsType = GoogleCloudDataplexV1DataAssetAccessGroupConfig::class;
  protected $accessGroupConfigsDataType = 'map';
  
  public $createTime;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $resource;
  
  public $uid;
  
  public $updateTime;

  
  public function setAccessGroupConfigs($accessGroupConfigs)
  {
    $this->accessGroupConfigs = $accessGroupConfigs;
  }
  
  public function getAccessGroupConfigs()
  {
    return $this->accessGroupConfigs;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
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


class_alias(GoogleCloudDataplexV1DataAsset::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataAsset');
