<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportModelOperationMetadataOutputInfo extends \Google\Model
{
  
  public $artifactOutputUri;
  
  public $imageOutputUri;

  
  public function setArtifactOutputUri($artifactOutputUri)
  {
    $this->artifactOutputUri = $artifactOutputUri;
  }
  
  public function getArtifactOutputUri()
  {
    return $this->artifactOutputUri;
  }
  
  public function setImageOutputUri($imageOutputUri)
  {
    $this->imageOutputUri = $imageOutputUri;
  }
  
  public function getImageOutputUri()
  {
    return $this->imageOutputUri;
  }
}


class_alias(GoogleCloudAiplatformV1ExportModelOperationMetadataOutputInfo::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportModelOperationMetadataOutputInfo');
