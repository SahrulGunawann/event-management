<?php


namespace Google\Service\CloudAsset;

class Asset extends \Google\Collection
{
  protected $collection_key = 'orgPolicy';
  protected $accessLevelType = GoogleIdentityAccesscontextmanagerV1AccessLevel::class;
  protected $accessLevelDataType = '';
  protected $accessPolicyType = GoogleIdentityAccesscontextmanagerV1AccessPolicy::class;
  protected $accessPolicyDataType = '';
  
  public $ancestors;
  protected $assetExceptionsType = AssetException::class;
  protected $assetExceptionsDataType = 'array';
  
  public $assetType;
  protected $iamPolicyType = Policy::class;
  protected $iamPolicyDataType = '';
  
  public $name;
  protected $orgPolicyType = GoogleCloudOrgpolicyV1Policy::class;
  protected $orgPolicyDataType = 'array';
  protected $osInventoryType = Inventory::class;
  protected $osInventoryDataType = '';
  protected $relatedAssetType = RelatedAsset::class;
  protected $relatedAssetDataType = '';
  protected $relatedAssetsType = RelatedAssets::class;
  protected $relatedAssetsDataType = '';
  protected $resourceType = CloudassetResource::class;
  protected $resourceDataType = '';
  protected $servicePerimeterType = GoogleIdentityAccesscontextmanagerV1ServicePerimeter::class;
  protected $servicePerimeterDataType = '';
  
  public $updateTime;

  
  public function setAccessLevel(GoogleIdentityAccesscontextmanagerV1AccessLevel $accessLevel)
  {
    $this->accessLevel = $accessLevel;
  }
  
  public function getAccessLevel()
  {
    return $this->accessLevel;
  }
  
  public function setAccessPolicy(GoogleIdentityAccesscontextmanagerV1AccessPolicy $accessPolicy)
  {
    $this->accessPolicy = $accessPolicy;
  }
  
  public function getAccessPolicy()
  {
    return $this->accessPolicy;
  }
  
  public function setAncestors($ancestors)
  {
    $this->ancestors = $ancestors;
  }
  
  public function getAncestors()
  {
    return $this->ancestors;
  }
  
  public function setAssetExceptions($assetExceptions)
  {
    $this->assetExceptions = $assetExceptions;
  }
  
  public function getAssetExceptions()
  {
    return $this->assetExceptions;
  }
  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setIamPolicy(Policy $iamPolicy)
  {
    $this->iamPolicy = $iamPolicy;
  }
  
  public function getIamPolicy()
  {
    return $this->iamPolicy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgPolicy($orgPolicy)
  {
    $this->orgPolicy = $orgPolicy;
  }
  
  public function getOrgPolicy()
  {
    return $this->orgPolicy;
  }
  
  public function setOsInventory(Inventory $osInventory)
  {
    $this->osInventory = $osInventory;
  }
  
  public function getOsInventory()
  {
    return $this->osInventory;
  }
  
  public function setRelatedAsset(RelatedAsset $relatedAsset)
  {
    $this->relatedAsset = $relatedAsset;
  }
  
  public function getRelatedAsset()
  {
    return $this->relatedAsset;
  }
  
  public function setRelatedAssets(RelatedAssets $relatedAssets)
  {
    $this->relatedAssets = $relatedAssets;
  }
  
  public function getRelatedAssets()
  {
    return $this->relatedAssets;
  }
  
  public function setResource(CloudassetResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setServicePerimeter(GoogleIdentityAccesscontextmanagerV1ServicePerimeter $servicePerimeter)
  {
    $this->servicePerimeter = $servicePerimeter;
  }
  
  public function getServicePerimeter()
  {
    return $this->servicePerimeter;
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


class_alias(Asset::class, 'Google_Service_CloudAsset_Asset');
