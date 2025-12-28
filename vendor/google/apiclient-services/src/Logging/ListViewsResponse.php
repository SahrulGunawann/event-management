<?php


namespace Google\Service\Logging;

class ListViewsResponse extends \Google\Collection
{
  protected $collection_key = 'views';
  
  public $nextPageToken;
  protected $viewsType = LogView::class;
  protected $viewsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setViews($views)
  {
    $this->views = $views;
  }
  
  public function getViews()
  {
    return $this->views;
  }
}


class_alias(ListViewsResponse::class, 'Google_Service_Logging_ListViewsResponse');
