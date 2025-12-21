<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1AnnotationMetadata extends \Google\Model
{
  protected $operatorMetadataType = GoogleCloudDatalabelingV1beta1OperatorMetadata::class;
  protected $operatorMetadataDataType = '';

  
  public function setOperatorMetadata(GoogleCloudDatalabelingV1beta1OperatorMetadata $operatorMetadata)
  {
    $this->operatorMetadata = $operatorMetadata;
  }
  
  public function getOperatorMetadata()
  {
    return $this->operatorMetadata;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1AnnotationMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1AnnotationMetadata');
