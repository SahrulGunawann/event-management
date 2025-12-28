<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1p7beta1RelationshipAttributes extends \Google\Model
{
  
  public $action;
  
  public $sourceResourceType;
  
  public $targetResourceType;
  
  public $type;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setSourceResourceType($sourceResourceType)
  {
    $this->sourceResourceType = $sourceResourceType;
  }
  
  public function getSourceResourceType()
  {
    return $this->sourceResourceType;
  }
  
  public function setTargetResourceType($targetResourceType)
  {
    $this->targetResourceType = $targetResourceType;
  }
  
  public function getTargetResourceType()
  {
    return $this->targetResourceType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudAssetV1p7beta1RelationshipAttributes::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1p7beta1RelationshipAttributes');
