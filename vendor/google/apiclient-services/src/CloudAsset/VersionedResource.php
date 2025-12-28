<?php


namespace Google\Service\CloudAsset;

class VersionedResource extends \Google\Collection
{
  protected $collection_key = 'assetExceptions';
  protected $assetExceptionsType = AssetException::class;
  protected $assetExceptionsDataType = 'array';
  
  public $resource;
  
  public $version;

  
  public function setAssetExceptions($assetExceptions)
  {
    $this->assetExceptions = $assetExceptions;
  }
  
  public function getAssetExceptions()
  {
    return $this->assetExceptions;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(VersionedResource::class, 'Google_Service_CloudAsset_VersionedResource');
