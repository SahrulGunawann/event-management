<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationInstanceMapInstance extends \Google\Model
{
  protected $mapInstanceType = GoogleCloudAiplatformV1EvaluationInstanceInstanceData::class;
  protected $mapInstanceDataType = 'map';

  
  public function setMapInstance($mapInstance)
  {
    $this->mapInstance = $mapInstance;
  }
  
  public function getMapInstance()
  {
    return $this->mapInstance;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationInstanceMapInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationInstanceMapInstance');
