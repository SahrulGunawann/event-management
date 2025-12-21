<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p1alpha1LabelTextEntityExtractionOperationMetadata extends \Google\Model
{
  protected $basicConfigType = GoogleCloudDatalabelingV1p1alpha1HumanAnnotationConfig::class;
  protected $basicConfigDataType = '';

  
  public function setBasicConfig(GoogleCloudDatalabelingV1p1alpha1HumanAnnotationConfig $basicConfig)
  {
    $this->basicConfig = $basicConfig;
  }
  
  public function getBasicConfig()
  {
    return $this->basicConfig;
  }
}


class_alias(GoogleCloudDatalabelingV1p1alpha1LabelTextEntityExtractionOperationMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p1alpha1LabelTextEntityExtractionOperationMetadata');
