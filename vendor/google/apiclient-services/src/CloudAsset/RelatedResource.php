<?php


namespace Google\Service\CloudAsset;

class RelatedResource extends \Google\Model
{
  
  public $assetType;
  
  public $fullResourceName;

  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
}


class_alias(RelatedResource::class, 'Google_Service_CloudAsset_RelatedResource');
