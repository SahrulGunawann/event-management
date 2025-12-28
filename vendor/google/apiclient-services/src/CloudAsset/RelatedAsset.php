<?php


namespace Google\Service\CloudAsset;

class RelatedAsset extends \Google\Collection
{
  protected $collection_key = 'ancestors';
  
  public $ancestors;
  
  public $asset;
  
  public $assetType;
  
  public $relationshipType;

  
  public function setAncestors($ancestors)
  {
    $this->ancestors = $ancestors;
  }
  
  public function getAncestors()
  {
    return $this->ancestors;
  }
  
  public function setAsset($asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setRelationshipType($relationshipType)
  {
    $this->relationshipType = $relationshipType;
  }
  
  public function getRelationshipType()
  {
    return $this->relationshipType;
  }
}


class_alias(RelatedAsset::class, 'Google_Service_CloudAsset_RelatedAsset');
