<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DynamicRetrievalConfig extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_MODE_DYNAMIC = 'MODE_DYNAMIC';
  
  public $dynamicThreshold;
  
  public $mode;

  
  public function setDynamicThreshold($dynamicThreshold)
  {
    $this->dynamicThreshold = $dynamicThreshold;
  }
  
  public function getDynamicThreshold()
  {
    return $this->dynamicThreshold;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(GoogleCloudAiplatformV1DynamicRetrievalConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DynamicRetrievalConfig');
