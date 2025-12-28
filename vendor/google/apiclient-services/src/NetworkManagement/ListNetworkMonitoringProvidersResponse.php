<?php


namespace Google\Service\NetworkManagement;

class ListNetworkMonitoringProvidersResponse extends \Google\Collection
{
  protected $collection_key = 'networkMonitoringProviders';
  protected $networkMonitoringProvidersType = NetworkMonitoringProvider::class;
  protected $networkMonitoringProvidersDataType = 'array';
  
  public $nextPageToken;

  
  public function setNetworkMonitoringProviders($networkMonitoringProviders)
  {
    $this->networkMonitoringProviders = $networkMonitoringProviders;
  }
  
  public function getNetworkMonitoringProviders()
  {
    return $this->networkMonitoringProviders;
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


class_alias(ListNetworkMonitoringProvidersResponse::class, 'Google_Service_NetworkManagement_ListNetworkMonitoringProvidersResponse');
