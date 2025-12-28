<?php


namespace Google\Service\Config;

class ListPreviewsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $previewsType = Preview::class;
  protected $previewsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPreviews($previews)
  {
    $this->previews = $previews;
  }
  
  public function getPreviews()
  {
    return $this->previews;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListPreviewsResponse::class, 'Google_Service_Config_ListPreviewsResponse');
