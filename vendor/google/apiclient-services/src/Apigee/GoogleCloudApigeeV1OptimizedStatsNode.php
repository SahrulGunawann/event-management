<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1OptimizedStatsNode extends \Google\Collection
{
  protected $collection_key = 'data';
  
  public $data;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
}


class_alias(GoogleCloudApigeeV1OptimizedStatsNode::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OptimizedStatsNode');
