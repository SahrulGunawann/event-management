<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1ListTagsResponse extends \Google\Collection
{
  protected $collection_key = 'tags';
  public $nextPageToken;
  protected $tagsType = GoogleCloudDatacatalogV1beta1Tag::class;
  protected $tagsDataType = 'array';

  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1ListTagsResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1ListTagsResponse');
