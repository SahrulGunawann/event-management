<?php


namespace Google\Service\ChecksService;

class ListPrivacyPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'privacyPolicies';
  
  public $nextPageToken;
  protected $privacyPoliciesType = PrivacyPolicy::class;
  protected $privacyPoliciesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrivacyPolicies($privacyPolicies)
  {
    $this->privacyPolicies = $privacyPolicies;
  }
  
  public function getPrivacyPolicies()
  {
    return $this->privacyPolicies;
  }
}


class_alias(ListPrivacyPoliciesResponse::class, 'Google_Service_ChecksService_ListPrivacyPoliciesResponse');
