<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1Edge extends \Google\Model
{
  
  public $sourceNode;
  
  public $targetNode;

  
  public function setSourceNode($sourceNode)
  {
    $this->sourceNode = $sourceNode;
  }
  
  public function getSourceNode()
  {
    return $this->sourceNode;
  }
  
  public function setTargetNode($targetNode)
  {
    $this->targetNode = $targetNode;
  }
  
  public function getTargetNode()
  {
    return $this->targetNode;
  }
}


class_alias(GoogleCloudAssetV1Edge::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1Edge');
