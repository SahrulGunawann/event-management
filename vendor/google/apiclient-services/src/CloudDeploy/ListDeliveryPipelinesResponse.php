<?php


namespace Google\Service\CloudDeploy;

class ListDeliveryPipelinesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $deliveryPipelinesType = DeliveryPipeline::class;
  protected $deliveryPipelinesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDeliveryPipelines($deliveryPipelines)
  {
    $this->deliveryPipelines = $deliveryPipelines;
  }
  
  public function getDeliveryPipelines()
  {
    return $this->deliveryPipelines;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListDeliveryPipelinesResponse::class, 'Google_Service_CloudDeploy_ListDeliveryPipelinesResponse');
