<?php


namespace Google\Service\BigtableAdmin;

class ListLogicalViewsResponse extends \Google\Collection
{
  protected $collection_key = 'logicalViews';
  protected $logicalViewsType = LogicalView::class;
  protected $logicalViewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLogicalViews($logicalViews)
  {
    $this->logicalViews = $logicalViews;
  }
  
  public function getLogicalViews()
  {
    return $this->logicalViews;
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


class_alias(ListLogicalViewsResponse::class, 'Google_Service_BigtableAdmin_ListLogicalViewsResponse');
