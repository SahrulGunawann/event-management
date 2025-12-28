<?php


namespace Google\Service\CloudComposer;

class ListImageVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'imageVersions';
  protected $imageVersionsType = ImageVersion::class;
  protected $imageVersionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setImageVersions($imageVersions)
  {
    $this->imageVersions = $imageVersions;
  }
  
  public function getImageVersions()
  {
    return $this->imageVersions;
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


class_alias(ListImageVersionsResponse::class, 'Google_Service_CloudComposer_ListImageVersionsResponse');
