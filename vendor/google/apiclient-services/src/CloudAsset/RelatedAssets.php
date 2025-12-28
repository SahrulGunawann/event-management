<?php


namespace Google\Service\CloudAsset;

class RelatedAssets extends \Google\Collection
{
  protected $collection_key = 'assets';
  protected $assetsType = RelatedAsset::class;
  protected $assetsDataType = 'array';
  protected $relationshipAttributesType = RelationshipAttributes::class;
  protected $relationshipAttributesDataType = '';

  
  public function setAssets($assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
  
  public function setRelationshipAttributes(RelationshipAttributes $relationshipAttributes)
  {
    $this->relationshipAttributes = $relationshipAttributes;
  }
  
  public function getRelationshipAttributes()
  {
    return $this->relationshipAttributes;
  }
}


class_alias(RelatedAssets::class, 'Google_Service_CloudAsset_RelatedAssets');
