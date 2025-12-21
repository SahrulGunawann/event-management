<?php


namespace Google\Service\WorkloadManager;

class ExternalDataSources extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_BIG_QUERY_TABLE = 'BIG_QUERY_TABLE';
  
  public $assetType;
  
  public $name;
  
  public $type;
  
  public $uri;

  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(ExternalDataSources::class, 'Google_Service_WorkloadManager_ExternalDataSources');
