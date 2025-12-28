<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1ResourceContext extends \Google\Collection
{
  protected $collection_key = 'ancestors';
  
  public $ancestors;
  
  public $assetType;
  
  public $resource;

  
  public function setAncestors($ancestors)
  {
    $this->ancestors = $ancestors;
  }
  
  public function getAncestors()
  {
    return $this->ancestors;
  }
  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudPolicysimulatorV1ResourceContext::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1ResourceContext');
