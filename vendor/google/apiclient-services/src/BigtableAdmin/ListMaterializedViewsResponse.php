<?php


namespace Google\Service\BigtableAdmin;

class ListMaterializedViewsResponse extends \Google\Collection
{
  protected $collection_key = 'materializedViews';
  protected $materializedViewsType = MaterializedView::class;
  protected $materializedViewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMaterializedViews($materializedViews)
  {
    $this->materializedViews = $materializedViews;
  }
  
  public function getMaterializedViews()
  {
    return $this->materializedViews;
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


class_alias(ListMaterializedViewsResponse::class, 'Google_Service_BigtableAdmin_ListMaterializedViewsResponse');
