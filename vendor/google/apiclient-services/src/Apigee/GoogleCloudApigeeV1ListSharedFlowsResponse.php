<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSharedFlowsResponse extends \Google\Collection
{
  protected $collection_key = 'sharedFlows';
  protected $sharedFlowsType = GoogleCloudApigeeV1SharedFlow::class;
  protected $sharedFlowsDataType = 'array';

  
  public function setSharedFlows($sharedFlows)
  {
    $this->sharedFlows = $sharedFlows;
  }
  
  public function getSharedFlows()
  {
    return $this->sharedFlows;
  }
}


class_alias(GoogleCloudApigeeV1ListSharedFlowsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSharedFlowsResponse');
