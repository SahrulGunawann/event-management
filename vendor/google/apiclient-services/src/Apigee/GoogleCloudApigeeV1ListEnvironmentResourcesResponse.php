<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListEnvironmentResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'resourceFile';
  protected $resourceFileType = GoogleCloudApigeeV1ResourceFile::class;
  protected $resourceFileDataType = 'array';

  
  public function setResourceFile($resourceFile)
  {
    $this->resourceFile = $resourceFile;
  }
  
  public function getResourceFile()
  {
    return $this->resourceFile;
  }
}


class_alias(GoogleCloudApigeeV1ListEnvironmentResourcesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListEnvironmentResourcesResponse');
