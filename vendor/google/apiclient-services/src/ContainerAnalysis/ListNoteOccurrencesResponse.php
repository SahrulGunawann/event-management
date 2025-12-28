<?php


namespace Google\Service\ContainerAnalysis;

class ListNoteOccurrencesResponse extends \Google\Collection
{
  protected $collection_key = 'occurrences';
  
  public $nextPageToken;
  protected $occurrencesType = Occurrence::class;
  protected $occurrencesDataType = 'array';

  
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
}


class_alias(ListNoteOccurrencesResponse::class, 'Google_Service_ContainerAnalysis_ListNoteOccurrencesResponse');
