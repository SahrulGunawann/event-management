<?php


namespace Google\Service\BigtableAdmin;

class ListAuthorizedViewsResponse extends \Google\Collection
{
  protected $collection_key = 'authorizedViews';
  protected $authorizedViewsType = AuthorizedView::class;
  protected $authorizedViewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAuthorizedViews($authorizedViews)
  {
    $this->authorizedViews = $authorizedViews;
  }
  
  public function getAuthorizedViews()
  {
    return $this->authorizedViews;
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


class_alias(ListAuthorizedViewsResponse::class, 'Google_Service_BigtableAdmin_ListAuthorizedViewsResponse');
