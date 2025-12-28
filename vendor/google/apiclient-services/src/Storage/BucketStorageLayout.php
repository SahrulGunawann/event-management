<?php


namespace Google\Service\Storage;

class BucketStorageLayout extends \Google\Model
{
  
  public $bucket;
  protected $customPlacementConfigType = BucketStorageLayoutCustomPlacementConfig::class;
  protected $customPlacementConfigDataType = '';
  protected $hierarchicalNamespaceType = BucketStorageLayoutHierarchicalNamespace::class;
  protected $hierarchicalNamespaceDataType = '';
  
  public $kind;
  
  public $location;
  
  public $locationType;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setCustomPlacementConfig(BucketStorageLayoutCustomPlacementConfig $customPlacementConfig)
  {
    $this->customPlacementConfig = $customPlacementConfig;
  }
  
  public function getCustomPlacementConfig()
  {
    return $this->customPlacementConfig;
  }
  
  public function setHierarchicalNamespace(BucketStorageLayoutHierarchicalNamespace $hierarchicalNamespace)
  {
    $this->hierarchicalNamespace = $hierarchicalNamespace;
  }
  
  public function getHierarchicalNamespace()
  {
    return $this->hierarchicalNamespace;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setLocationType($locationType)
  {
    $this->locationType = $locationType;
  }
  
  public function getLocationType()
  {
    return $this->locationType;
  }
}


class_alias(BucketStorageLayout::class, 'Google_Service_Storage_BucketStorageLayout');
