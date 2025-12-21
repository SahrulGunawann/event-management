<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1SearchRelatedAccountGroupMembershipsResponse extends \Google\Collection
{
  protected $collection_key = 'relatedAccountGroupMemberships';
  
  public $nextPageToken;
  protected $relatedAccountGroupMembershipsType = GoogleCloudRecaptchaenterpriseV1RelatedAccountGroupMembership::class;
  protected $relatedAccountGroupMembershipsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRelatedAccountGroupMemberships($relatedAccountGroupMemberships)
  {
    $this->relatedAccountGroupMemberships = $relatedAccountGroupMemberships;
  }
  
  public function getRelatedAccountGroupMemberships()
  {
    return $this->relatedAccountGroupMemberships;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1SearchRelatedAccountGroupMembershipsResponse::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1SearchRelatedAccountGroupMembershipsResponse');
