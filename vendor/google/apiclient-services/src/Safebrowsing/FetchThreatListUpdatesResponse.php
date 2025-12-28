<?php


namespace Google\Service\Safebrowsing;

class FetchThreatListUpdatesResponse extends \Google\Collection
{
  protected $collection_key = 'listUpdateResponses';
  protected $listUpdateResponsesType = ListUpdateResponse::class;
  protected $listUpdateResponsesDataType = 'array';
  public $listUpdateResponses;
  
  public $minimumWaitDuration;

  
  public function setListUpdateResponses($listUpdateResponses)
  {
    $this->listUpdateResponses = $listUpdateResponses;
  }
  
  public function getListUpdateResponses()
  {
    return $this->listUpdateResponses;
  }
  
  public function setMinimumWaitDuration($minimumWaitDuration)
  {
    $this->minimumWaitDuration = $minimumWaitDuration;
  }
  
  public function getMinimumWaitDuration()
  {
    return $this->minimumWaitDuration;
  }
}


class_alias(FetchThreatListUpdatesResponse::class, 'Google_Service_Safebrowsing_FetchThreatListUpdatesResponse');
