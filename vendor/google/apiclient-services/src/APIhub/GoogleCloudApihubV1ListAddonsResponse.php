<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListAddonsResponse extends \Google\Collection
{
  protected $collection_key = 'addons';
  protected $addonsType = GoogleCloudApihubV1Addon::class;
  protected $addonsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAddons($addons)
  {
    $this->addons = $addons;
  }
  
  public function getAddons()
  {
    return $this->addons;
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


class_alias(GoogleCloudApihubV1ListAddonsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListAddonsResponse');
