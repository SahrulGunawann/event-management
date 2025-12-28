<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p2alpha1OutputConfig extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudDatalabelingV1p2alpha1GcsDestination::class;
  protected $gcsDestinationDataType = '';
  protected $gcsFolderDestinationType = GoogleCloudDatalabelingV1p2alpha1GcsFolderDestination::class;
  protected $gcsFolderDestinationDataType = '';

  
  public function setGcsDestination(GoogleCloudDatalabelingV1p2alpha1GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setGcsFolderDestination(GoogleCloudDatalabelingV1p2alpha1GcsFolderDestination $gcsFolderDestination)
  {
    $this->gcsFolderDestination = $gcsFolderDestination;
  }
  
  public function getGcsFolderDestination()
  {
    return $this->gcsFolderDestination;
  }
}


class_alias(GoogleCloudDatalabelingV1p2alpha1OutputConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p2alpha1OutputConfig');
