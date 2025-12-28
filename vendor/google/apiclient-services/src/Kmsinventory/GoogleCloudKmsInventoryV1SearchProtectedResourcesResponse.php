<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsInventoryV1SearchProtectedResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'protectedResources';
  
  public $nextPageToken;
  protected $protectedResourcesType = GoogleCloudKmsInventoryV1ProtectedResource::class;
  protected $protectedResourcesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProtectedResources($protectedResources)
  {
    $this->protectedResources = $protectedResources;
  }
  
  public function getProtectedResources()
  {
    return $this->protectedResources;
  }
}


class_alias(GoogleCloudKmsInventoryV1SearchProtectedResourcesResponse::class, 'Google_Service_Kmsinventory_GoogleCloudKmsInventoryV1SearchProtectedResourcesResponse');
