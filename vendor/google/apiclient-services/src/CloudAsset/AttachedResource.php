<?php


namespace Google\Service\CloudAsset;

class AttachedResource extends \Google\Collection
{
  protected $collection_key = 'versionedResources';
  
  public $assetType;
  protected $versionedResourcesType = VersionedResource::class;
  protected $versionedResourcesDataType = 'array';

  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setVersionedResources($versionedResources)
  {
    $this->versionedResources = $versionedResources;
  }
  
  public function getVersionedResources()
  {
    return $this->versionedResources;
  }
}


class_alias(AttachedResource::class, 'Google_Service_CloudAsset_AttachedResource');
