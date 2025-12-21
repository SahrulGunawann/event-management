<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionDeployVertex extends \Google\Collection
{
  protected $collection_key = 'multiDeployVertex';
  protected $multiDeployVertexType = GoogleCloudAiplatformV1PublisherModelCallToActionDeploy::class;
  protected $multiDeployVertexDataType = 'array';

  
  public function setMultiDeployVertex($multiDeployVertex)
  {
    $this->multiDeployVertex = $multiDeployVertex;
  }
  
  public function getMultiDeployVertex()
  {
    return $this->multiDeployVertex;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionDeployVertex::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionDeployVertex');
