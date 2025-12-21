<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportDataOperationMetadata extends \Google\Model
{
  
  public $gcsOutputDirectory;
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';

  
  public function setGcsOutputDirectory($gcsOutputDirectory)
  {
    $this->gcsOutputDirectory = $gcsOutputDirectory;
  }
  
  public function getGcsOutputDirectory()
  {
    return $this->gcsOutputDirectory;
  }
  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1ExportDataOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportDataOperationMetadata');
