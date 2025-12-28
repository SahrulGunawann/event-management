<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class FindSalesPartnerManagedClientsResponse extends \Google\Collection
{
  protected $collection_key = 'clientData';
  protected $clientDataType = ClientData::class;
  protected $clientDataDataType = 'array';

  
  public function setClientData($clientData)
  {
    $this->clientData = $clientData;
  }
  
  public function getClientData()
  {
    return $this->clientData;
  }
}


class_alias(FindSalesPartnerManagedClientsResponse::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_FindSalesPartnerManagedClientsResponse');
