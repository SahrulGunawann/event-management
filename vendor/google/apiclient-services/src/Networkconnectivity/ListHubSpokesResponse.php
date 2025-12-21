<?php


namespace Google\Service\Networkconnectivity;

class ListHubSpokesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $spokesType = Spoke::class;
  protected $spokesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSpokes($spokes)
  {
    $this->spokes = $spokes;
  }
  
  public function getSpokes()
  {
    return $this->spokes;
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


class_alias(ListHubSpokesResponse::class, 'Google_Service_Networkconnectivity_ListHubSpokesResponse');
