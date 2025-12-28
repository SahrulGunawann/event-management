<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV2ListPolicyOrchestratorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $policyOrchestratorsType = GoogleCloudOsconfigV2PolicyOrchestrator::class;
  protected $policyOrchestratorsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicyOrchestrators($policyOrchestrators)
  {
    $this->policyOrchestrators = $policyOrchestrators;
  }
  
  public function getPolicyOrchestrators()
  {
    return $this->policyOrchestrators;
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


class_alias(GoogleCloudOsconfigV2ListPolicyOrchestratorsResponse::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV2ListPolicyOrchestratorsResponse');
