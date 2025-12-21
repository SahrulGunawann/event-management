<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsInventoryV1ProtectedResource extends \Google\Collection
{
  protected $collection_key = 'cryptoKeyVersions';
  
  public $cloudProduct;
  
  public $createTime;
  
  public $cryptoKeyVersion;
  
  public $cryptoKeyVersions;
  
  public $labels;
  
  public $location;
  
  public $name;
  
  public $project;
  
  public $projectId;
  
  public $resourceType;

  
  public function setCloudProduct($cloudProduct)
  {
    $this->cloudProduct = $cloudProduct;
  }
  
  public function getCloudProduct()
  {
    return $this->cloudProduct;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyVersion($cryptoKeyVersion)
  {
    $this->cryptoKeyVersion = $cryptoKeyVersion;
  }
  
  public function getCryptoKeyVersion()
  {
    return $this->cryptoKeyVersion;
  }
  
  public function setCryptoKeyVersions($cryptoKeyVersions)
  {
    $this->cryptoKeyVersions = $cryptoKeyVersions;
  }
  
  public function getCryptoKeyVersions()
  {
    return $this->cryptoKeyVersions;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(GoogleCloudKmsInventoryV1ProtectedResource::class, 'Google_Service_Kmsinventory_GoogleCloudKmsInventoryV1ProtectedResource');
