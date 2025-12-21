<?php


namespace Google\Service\APIManagement;

class ApiObservation extends \Google\Collection
{
  
  public const STYLE_STYLE_UNSPECIFIED = 'STYLE_UNSPECIFIED';
  
  public const STYLE_REST = 'REST';
  
  public const STYLE_GRPC = 'GRPC';
  
  public const STYLE_GRAPHQL = 'GRAPHQL';
  protected $collection_key = 'tags';
  
  public $apiOperationCount;
  
  public $createTime;
  
  public $hostname;
  
  public $lastEventDetectedTime;
  
  public $name;
  
  public $serverIps;
  
  public $sourceLocations;
  
  public $style;
  
  public $tags;
  
  public $updateTime;

  
  public function setApiOperationCount($apiOperationCount)
  {
    $this->apiOperationCount = $apiOperationCount;
  }
  
  public function getApiOperationCount()
  {
    return $this->apiOperationCount;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setLastEventDetectedTime($lastEventDetectedTime)
  {
    $this->lastEventDetectedTime = $lastEventDetectedTime;
  }
  
  public function getLastEventDetectedTime()
  {
    return $this->lastEventDetectedTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServerIps($serverIps)
  {
    $this->serverIps = $serverIps;
  }
  
  public function getServerIps()
  {
    return $this->serverIps;
  }
  
  public function setSourceLocations($sourceLocations)
  {
    $this->sourceLocations = $sourceLocations;
  }
  
  public function getSourceLocations()
  {
    return $this->sourceLocations;
  }
  
  public function setStyle($style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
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


class_alias(ApiObservation::class, 'Google_Service_APIManagement_ApiObservation');
