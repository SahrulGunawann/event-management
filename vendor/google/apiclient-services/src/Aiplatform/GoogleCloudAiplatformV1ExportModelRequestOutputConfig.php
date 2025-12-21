<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportModelRequestOutputConfig extends \Google\Model
{
  protected $artifactDestinationType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $artifactDestinationDataType = '';
  
  public $exportFormatId;
  protected $imageDestinationType = GoogleCloudAiplatformV1ContainerRegistryDestination::class;
  protected $imageDestinationDataType = '';

  
  public function setArtifactDestination(GoogleCloudAiplatformV1GcsDestination $artifactDestination)
  {
    $this->artifactDestination = $artifactDestination;
  }
  
  public function getArtifactDestination()
  {
    return $this->artifactDestination;
  }
  
  public function setExportFormatId($exportFormatId)
  {
    $this->exportFormatId = $exportFormatId;
  }
  
  public function getExportFormatId()
  {
    return $this->exportFormatId;
  }
  
  public function setImageDestination(GoogleCloudAiplatformV1ContainerRegistryDestination $imageDestination)
  {
    $this->imageDestination = $imageDestination;
  }
  
  public function getImageDestination()
  {
    return $this->imageDestination;
  }
}


class_alias(GoogleCloudAiplatformV1ExportModelRequestOutputConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportModelRequestOutputConfig');
