<?php


namespace Google\Service\AnalyticsHub;

class ListOrgDataExchangesResponse extends \Google\Collection
{
  protected $collection_key = 'dataExchanges';
  protected $dataExchangesType = DataExchange::class;
  protected $dataExchangesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataExchanges($dataExchanges)
  {
    $this->dataExchanges = $dataExchanges;
  }
  
  public function getDataExchanges()
  {
    return $this->dataExchanges;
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


class_alias(ListOrgDataExchangesResponse::class, 'Google_Service_AnalyticsHub_ListOrgDataExchangesResponse');
