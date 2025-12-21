<?php


namespace Google\Service\Dataproc;

class ListAutoscalingPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $nextPageToken;
  protected $policiesType = AutoscalingPolicy::class;
  protected $policiesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(ListAutoscalingPoliciesResponse::class, 'Google_Service_Dataproc_ListAutoscalingPoliciesResponse');
