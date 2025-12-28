<?php


namespace Google\Service\ContainerAnalysis;

class ListOccurrencesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $occurrencesType = Occurrence::class;
  protected $occurrencesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOccurrences($occurrences)
  {
    $this->occurrences = $occurrences;
  }
  
  public function getOccurrences()
  {
    return $this->occurrences;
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


class_alias(ListOccurrencesResponse::class, 'Google_Service_ContainerAnalysis_ListOccurrencesResponse');
