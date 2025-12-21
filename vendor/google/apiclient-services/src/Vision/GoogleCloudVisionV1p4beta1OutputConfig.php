<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1OutputConfig extends \Google\Model
{
  
  public $batchSize;
  protected $gcsDestinationType = GoogleCloudVisionV1p4beta1GcsDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setBatchSize($batchSize)
  {
    $this->batchSize = $batchSize;
  }
  
  public function getBatchSize()
  {
    return $this->batchSize;
  }
  
  public function setGcsDestination(GoogleCloudVisionV1p4beta1GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(GoogleCloudVisionV1p4beta1OutputConfig::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1OutputConfig');
