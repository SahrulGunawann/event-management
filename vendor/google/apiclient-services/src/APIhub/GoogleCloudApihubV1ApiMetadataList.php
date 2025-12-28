<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApiMetadataList extends \Google\Collection
{
  protected $collection_key = 'apiMetadata';
  protected $apiMetadataType = GoogleCloudApihubV1APIMetadata::class;
  protected $apiMetadataDataType = 'array';

  
  public function setApiMetadata($apiMetadata)
  {
    $this->apiMetadata = $apiMetadata;
  }
  
  public function getApiMetadata()
  {
    return $this->apiMetadata;
  }
}


class_alias(GoogleCloudApihubV1ApiMetadataList::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApiMetadataList');
