<?php


namespace Google\Service\BigtableAdmin;

class ListHotTabletsResponse extends \Google\Collection
{
  protected $collection_key = 'hotTablets';
  protected $hotTabletsType = HotTablet::class;
  protected $hotTabletsDataType = 'array';
  
  public $nextPageToken;

  
  public function setHotTablets($hotTablets)
  {
    $this->hotTablets = $hotTablets;
  }
  
  public function getHotTablets()
  {
    return $this->hotTablets;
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


class_alias(ListHotTabletsResponse::class, 'Google_Service_BigtableAdmin_ListHotTabletsResponse');
