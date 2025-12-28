<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1LabelVideoObjectTrackingOperationMetadata extends \Google\Model
{
  protected $basicConfigType = GoogleCloudDatalabelingV1beta1HumanAnnotationConfig::class;
  protected $basicConfigDataType = '';

  
  public function setBasicConfig(GoogleCloudDatalabelingV1beta1HumanAnnotationConfig $basicConfig)
  {
    $this->basicConfig = $basicConfig;
  }
  
  public function getBasicConfig()
  {
    return $this->basicConfig;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1LabelVideoObjectTrackingOperationMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1LabelVideoObjectTrackingOperationMetadata');
