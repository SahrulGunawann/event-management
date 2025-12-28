<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadIndexDatapointsRequest extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $deployedIndexId;
  
  public $ids;

  
  public function setDeployedIndexId($deployedIndexId)
  {
    $this->deployedIndexId = $deployedIndexId;
  }
  
  public function getDeployedIndexId()
  {
    return $this->deployedIndexId;
  }
  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
}


class_alias(GoogleCloudAiplatformV1ReadIndexDatapointsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadIndexDatapointsRequest');
