<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1OutputConfig extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudDatalabelingV1beta1GcsDestination::class;
  protected $gcsDestinationDataType = '';
  protected $gcsFolderDestinationType = GoogleCloudDatalabelingV1beta1GcsFolderDestination::class;
  protected $gcsFolderDestinationDataType = '';

  
  public function setGcsDestination(GoogleCloudDatalabelingV1beta1GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setGcsFolderDestination(GoogleCloudDatalabelingV1beta1GcsFolderDestination $gcsFolderDestination)
  {
    $this->gcsFolderDestination = $gcsFolderDestination;
  }
  
  public function getGcsFolderDestination()
  {
    return $this->gcsFolderDestination;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1OutputConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1OutputConfig');
