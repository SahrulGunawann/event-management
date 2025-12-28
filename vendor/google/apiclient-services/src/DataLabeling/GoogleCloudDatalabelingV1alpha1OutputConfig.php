<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1alpha1OutputConfig extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudDatalabelingV1alpha1GcsDestination::class;
  protected $gcsDestinationDataType = '';
  protected $gcsFolderDestinationType = GoogleCloudDatalabelingV1alpha1GcsFolderDestination::class;
  protected $gcsFolderDestinationDataType = '';

  
  public function setGcsDestination(GoogleCloudDatalabelingV1alpha1GcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setGcsFolderDestination(GoogleCloudDatalabelingV1alpha1GcsFolderDestination $gcsFolderDestination)
  {
    $this->gcsFolderDestination = $gcsFolderDestination;
  }
  
  public function getGcsFolderDestination()
  {
    return $this->gcsFolderDestination;
  }
}


class_alias(GoogleCloudDatalabelingV1alpha1OutputConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1alpha1OutputConfig');
