<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchMigrateResourcesRequest extends \Google\Collection
{
  protected $collection_key = 'migrateResourceRequests';
  protected $migrateResourceRequestsType = GoogleCloudAiplatformV1MigrateResourceRequest::class;
  protected $migrateResourceRequestsDataType = 'array';

  
  public function setMigrateResourceRequests($migrateResourceRequests)
  {
    $this->migrateResourceRequests = $migrateResourceRequests;
  }
  
  public function getMigrateResourceRequests()
  {
    return $this->migrateResourceRequests;
  }
}


class_alias(GoogleCloudAiplatformV1BatchMigrateResourcesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchMigrateResourcesRequest');
