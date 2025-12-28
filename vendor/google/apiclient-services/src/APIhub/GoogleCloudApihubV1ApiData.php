<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApiData extends \Google\Model
{
  protected $apiMetadataListType = GoogleCloudApihubV1ApiMetadataList::class;
  protected $apiMetadataListDataType = '';

  
  public function setApiMetadataList(GoogleCloudApihubV1ApiMetadataList $apiMetadataList)
  {
    $this->apiMetadataList = $apiMetadataList;
  }
  
  public function getApiMetadataList()
  {
    return $this->apiMetadataList;
  }
}


class_alias(GoogleCloudApihubV1ApiData::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApiData');
