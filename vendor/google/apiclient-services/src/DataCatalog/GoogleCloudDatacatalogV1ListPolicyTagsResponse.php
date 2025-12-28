<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ListPolicyTagsResponse extends \Google\Collection
{
  protected $collection_key = 'policyTags';
  
  public $nextPageToken;
  protected $policyTagsType = GoogleCloudDatacatalogV1PolicyTag::class;
  protected $policyTagsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPolicyTags($policyTags)
  {
    $this->policyTags = $policyTags;
  }
  
  public function getPolicyTags()
  {
    return $this->policyTags;
  }
}


class_alias(GoogleCloudDatacatalogV1ListPolicyTagsResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ListPolicyTagsResponse');
