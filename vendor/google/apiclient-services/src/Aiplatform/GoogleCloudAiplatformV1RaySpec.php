<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RaySpec extends \Google\Model
{
  
  public $headNodeResourcePoolId;
  
  public $imageUri;
  protected $rayLogsSpecType = GoogleCloudAiplatformV1RayLogsSpec::class;
  protected $rayLogsSpecDataType = '';
  protected $rayMetricSpecType = GoogleCloudAiplatformV1RayMetricSpec::class;
  protected $rayMetricSpecDataType = '';
  
  public $resourcePoolImages;

  
  public function setHeadNodeResourcePoolId($headNodeResourcePoolId)
  {
    $this->headNodeResourcePoolId = $headNodeResourcePoolId;
  }
  
  public function getHeadNodeResourcePoolId()
  {
    return $this->headNodeResourcePoolId;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setRayLogsSpec(GoogleCloudAiplatformV1RayLogsSpec $rayLogsSpec)
  {
    $this->rayLogsSpec = $rayLogsSpec;
  }
  
  public function getRayLogsSpec()
  {
    return $this->rayLogsSpec;
  }
  
  public function setRayMetricSpec(GoogleCloudAiplatformV1RayMetricSpec $rayMetricSpec)
  {
    $this->rayMetricSpec = $rayMetricSpec;
  }
  
  public function getRayMetricSpec()
  {
    return $this->rayMetricSpec;
  }
  
  public function setResourcePoolImages($resourcePoolImages)
  {
    $this->resourcePoolImages = $resourcePoolImages;
  }
  
  public function getResourcePoolImages()
  {
    return $this->resourcePoolImages;
  }
}


class_alias(GoogleCloudAiplatformV1RaySpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RaySpec');
