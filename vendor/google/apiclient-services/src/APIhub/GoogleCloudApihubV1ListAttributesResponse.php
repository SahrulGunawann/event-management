<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListAttributesResponse extends \Google\Collection
{
  protected $collection_key = 'attributes';
  protected $attributesType = GoogleCloudApihubV1Attribute::class;
  protected $attributesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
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


class_alias(GoogleCloudApihubV1ListAttributesResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListAttributesResponse');
