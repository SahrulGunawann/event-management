<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchMigratableResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'migratableResources';
  protected $migratableResourcesType = GoogleCloudAiplatformV1MigratableResource::class;
  protected $migratableResourcesDataType = 'array';
  
  public $nextPageToken;

  
  public function setMigratableResources($migratableResources)
  {
    $this->migratableResources = $migratableResources;
  }
  
  public function getMigratableResources()
  {
    return $this->migratableResources;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudAiplatformV1SearchMigratableResourcesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchMigratableResourcesResponse');
