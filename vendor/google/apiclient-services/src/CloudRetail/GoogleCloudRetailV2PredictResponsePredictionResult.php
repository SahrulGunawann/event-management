<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2PredictResponsePredictionResult extends \Google\Model
{
  
  public $id;
  
  public $metadata;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleCloudRetailV2PredictResponsePredictionResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2PredictResponsePredictionResult');
