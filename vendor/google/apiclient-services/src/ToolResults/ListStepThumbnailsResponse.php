<?php


namespace Google\Service\ToolResults;

class ListStepThumbnailsResponse extends \Google\Collection
{
  protected $collection_key = 'thumbnails';
  
  public $nextPageToken;
  protected $thumbnailsType = Image::class;
  protected $thumbnailsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setThumbnails($thumbnails)
  {
    $this->thumbnails = $thumbnails;
  }
  
  public function getThumbnails()
  {
    return $this->thumbnails;
  }
}


class_alias(ListStepThumbnailsResponse::class, 'Google_Service_ToolResults_ListStepThumbnailsResponse');
