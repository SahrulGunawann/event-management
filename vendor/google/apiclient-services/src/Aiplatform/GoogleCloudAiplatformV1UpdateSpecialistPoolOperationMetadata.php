<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UpdateSpecialistPoolOperationMetadata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  
  public $specialistPool;

  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setSpecialistPool($specialistPool)
  {
    $this->specialistPool = $specialistPool;
  }
  
  public function getSpecialistPool()
  {
    return $this->specialistPool;
  }
}


class_alias(GoogleCloudAiplatformV1UpdateSpecialistPoolOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UpdateSpecialistPoolOperationMetadata');
