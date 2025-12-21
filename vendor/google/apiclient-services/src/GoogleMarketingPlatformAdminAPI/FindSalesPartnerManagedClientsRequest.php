<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class FindSalesPartnerManagedClientsRequest extends \Google\Model
{
  
  public $isActive;

  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
}


class_alias(FindSalesPartnerManagedClientsRequest::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_FindSalesPartnerManagedClientsRequest');
