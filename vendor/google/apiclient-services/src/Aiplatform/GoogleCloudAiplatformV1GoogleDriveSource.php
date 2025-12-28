<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GoogleDriveSource extends \Google\Collection
{
  protected $collection_key = 'resourceIds';
  protected $resourceIdsType = GoogleCloudAiplatformV1GoogleDriveSourceResourceId::class;
  protected $resourceIdsDataType = 'array';

  
  public function setResourceIds($resourceIds)
  {
    $this->resourceIds = $resourceIds;
  }
  
  public function getResourceIds()
  {
    return $this->resourceIds;
  }
}


class_alias(GoogleCloudAiplatformV1GoogleDriveSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GoogleDriveSource');
