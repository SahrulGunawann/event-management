<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ResourceRuntimeSpec extends \Google\Model
{
  protected $raySpecType = GoogleCloudAiplatformV1RaySpec::class;
  protected $raySpecDataType = '';
  protected $serviceAccountSpecType = GoogleCloudAiplatformV1ServiceAccountSpec::class;
  protected $serviceAccountSpecDataType = '';

  
  public function setRaySpec(GoogleCloudAiplatformV1RaySpec $raySpec)
  {
    $this->raySpec = $raySpec;
  }
  
  public function getRaySpec()
  {
    return $this->raySpec;
  }
  
  public function setServiceAccountSpec(GoogleCloudAiplatformV1ServiceAccountSpec $serviceAccountSpec)
  {
    $this->serviceAccountSpec = $serviceAccountSpec;
  }
  
  public function getServiceAccountSpec()
  {
    return $this->serviceAccountSpec;
  }
}


class_alias(GoogleCloudAiplatformV1ResourceRuntimeSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ResourceRuntimeSpec');
