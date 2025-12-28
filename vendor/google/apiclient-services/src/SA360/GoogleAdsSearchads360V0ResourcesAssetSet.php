<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAssetSet extends \Google\Model
{
  
  public $id;
  
  public $resourceName;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAssetSet::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAssetSet');
