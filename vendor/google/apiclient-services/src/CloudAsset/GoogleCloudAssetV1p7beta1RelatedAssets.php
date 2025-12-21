<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1p7beta1RelatedAssets extends \Google\Collection
{
  protected $collection_key = 'assets';
  protected $assetsType = GoogleCloudAssetV1p7beta1RelatedAsset::class;
  protected $assetsDataType = 'array';
  protected $relationshipAttributesType = GoogleCloudAssetV1p7beta1RelationshipAttributes::class;
  protected $relationshipAttributesDataType = '';

  
  public function setAssets($assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
  
  public function setRelationshipAttributes(GoogleCloudAssetV1p7beta1RelationshipAttributes $relationshipAttributes)
  {
    $this->relationshipAttributes = $relationshipAttributes;
  }
  
  public function getRelationshipAttributes()
  {
    return $this->relationshipAttributes;
  }
}


class_alias(GoogleCloudAssetV1p7beta1RelatedAssets::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1p7beta1RelatedAssets');
