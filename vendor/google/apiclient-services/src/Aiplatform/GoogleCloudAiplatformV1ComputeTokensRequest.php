<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ComputeTokensRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  protected $contentsType = GoogleCloudAiplatformV1Content::class;
  protected $contentsDataType = 'array';
  
  public $instances;
  
  public $model;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(GoogleCloudAiplatformV1ComputeTokensRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ComputeTokensRequest');
