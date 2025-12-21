<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PartMediaResolution extends \Google\Model
{
  
  public const LEVEL_MEDIA_RESOLUTION_UNSPECIFIED = 'MEDIA_RESOLUTION_UNSPECIFIED';
  
  public const LEVEL_MEDIA_RESOLUTION_LOW = 'MEDIA_RESOLUTION_LOW';
  
  public const LEVEL_MEDIA_RESOLUTION_MEDIUM = 'MEDIA_RESOLUTION_MEDIUM';
  
  public const LEVEL_MEDIA_RESOLUTION_HIGH = 'MEDIA_RESOLUTION_HIGH';
  
  public $level;

  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
}


class_alias(GoogleCloudAiplatformV1PartMediaResolution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PartMediaResolution');
