<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MetadataStoreMetadataStoreState extends \Google\Model
{
  
  public $diskUtilizationBytes;

  
  public function setDiskUtilizationBytes($diskUtilizationBytes)
  {
    $this->diskUtilizationBytes = $diskUtilizationBytes;
  }
  
  public function getDiskUtilizationBytes()
  {
    return $this->diskUtilizationBytes;
  }
}


class_alias(GoogleCloudAiplatformV1MetadataStoreMetadataStoreState::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MetadataStoreMetadataStoreState');
