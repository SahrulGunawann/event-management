<?php


namespace Google\Service\SecurityPosture;

class ListPosturesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $posturesType = Posture::class;
  protected $posturesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPostures($postures)
  {
    $this->postures = $postures;
  }
  
  public function getPostures()
  {
    return $this->postures;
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


class_alias(ListPosturesResponse::class, 'Google_Service_SecurityPosture_ListPosturesResponse');
