<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GroundingMetadataSourceFlaggingUri extends \Google\Model
{
  
  public $flagContentUri;
  
  public $sourceId;

  
  public function setFlagContentUri($flagContentUri)
  {
    $this->flagContentUri = $flagContentUri;
  }
  
  public function getFlagContentUri()
  {
    return $this->flagContentUri;
  }
  
  public function setSourceId($sourceId)
  {
    $this->sourceId = $sourceId;
  }
  
  public function getSourceId()
  {
    return $this->sourceId;
  }
}


class_alias(GoogleCloudAiplatformV1GroundingMetadataSourceFlaggingUri::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GroundingMetadataSourceFlaggingUri');
