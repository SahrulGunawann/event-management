<?php


namespace Google\Service\Networkconnectivity;

class ListMulticloudDataTransferSupportedServicesResponse extends \Google\Collection
{
  protected $collection_key = 'multicloudDataTransferSupportedServices';
  protected $multicloudDataTransferSupportedServicesType = MulticloudDataTransferSupportedService::class;
  protected $multicloudDataTransferSupportedServicesDataType = 'array';
  
  public $nextPageToken;

  
  public function setMulticloudDataTransferSupportedServices($multicloudDataTransferSupportedServices)
  {
    $this->multicloudDataTransferSupportedServices = $multicloudDataTransferSupportedServices;
  }
  
  public function getMulticloudDataTransferSupportedServices()
  {
    return $this->multicloudDataTransferSupportedServices;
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


class_alias(ListMulticloudDataTransferSupportedServicesResponse::class, 'Google_Service_Networkconnectivity_ListMulticloudDataTransferSupportedServicesResponse');
