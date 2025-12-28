<?php


namespace Google\Service\Dns;

class ResponsePoliciesListResponse extends \Google\Collection
{
  protected $collection_key = 'responsePolicies';
  
  public $nextPageToken;
  protected $responsePoliciesType = ResponsePolicy::class;
  protected $responsePoliciesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResponsePolicies($responsePolicies)
  {
    $this->responsePolicies = $responsePolicies;
  }
  
  public function getResponsePolicies()
  {
    return $this->responsePolicies;
  }
}


class_alias(ResponsePoliciesListResponse::class, 'Google_Service_Dns_ResponsePoliciesListResponse');
