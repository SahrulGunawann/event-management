<?php


namespace Google\Service\OnDemandScanning;

class ListVulnerabilitiesResponseV1 extends \Google\Collection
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


class_alias(ListVulnerabilitiesResponseV1::class, 'Google_Service_OnDemandScanning_ListVulnerabilitiesResponseV1');
