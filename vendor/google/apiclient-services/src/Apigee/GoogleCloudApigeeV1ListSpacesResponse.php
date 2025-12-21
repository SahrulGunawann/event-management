<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSpacesResponse extends \Google\Collection
{
  protected $collection_key = 'spaces';
  
  public $nextPageToken;
  protected $spacesType = GoogleCloudApigeeV1Space::class;
  protected $spacesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSpaces($spaces)
  {
    $this->spaces = $spaces;
  }
  
  public function getSpaces()
  {
    return $this->spaces;
  }
}


class_alias(GoogleCloudApigeeV1ListSpacesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSpacesResponse');
