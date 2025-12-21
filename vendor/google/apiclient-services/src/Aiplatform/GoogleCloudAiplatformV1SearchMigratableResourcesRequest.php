<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchMigratableResourcesRequest extends \Google\Model
{
  
  public $filter;
  
  public $pageSize;
  
  public $pageToken;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
}


class_alias(GoogleCloudAiplatformV1SearchMigratableResourcesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchMigratableResourcesRequest');
