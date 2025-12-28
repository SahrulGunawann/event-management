<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SampledShapleyAttribution extends \Google\Model
{
  
  public $pathCount;

  
  public function setPathCount($pathCount)
  {
    $this->pathCount = $pathCount;
  }
  
  public function getPathCount()
  {
    return $this->pathCount;
  }
}


class_alias(GoogleCloudAiplatformV1SampledShapleyAttribution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SampledShapleyAttribution');
