<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchMigrateResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'migrateResourceResponses';
  protected $migrateResourceResponsesType = GoogleCloudAiplatformV1MigrateResourceResponse::class;
  protected $migrateResourceResponsesDataType = 'array';

  
  public function setMigrateResourceResponses($migrateResourceResponses)
  {
    $this->migrateResourceResponses = $migrateResourceResponses;
  }
  
  public function getMigrateResourceResponses()
  {
    return $this->migrateResourceResponses;
  }
}


class_alias(GoogleCloudAiplatformV1BatchMigrateResourcesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchMigrateResourcesResponse');
