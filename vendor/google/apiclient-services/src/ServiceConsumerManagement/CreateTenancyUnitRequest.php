<?php


namespace Google\Service\ServiceConsumerManagement;

class CreateTenancyUnitRequest extends \Google\Model
{
  
  public $tenancyUnitId;

  
  public function setTenancyUnitId($tenancyUnitId)
  {
    $this->tenancyUnitId = $tenancyUnitId;
  }
  
  public function getTenancyUnitId()
  {
    return $this->tenancyUnitId;
  }
}


class_alias(CreateTenancyUnitRequest::class, 'Google_Service_ServiceConsumerManagement_CreateTenancyUnitRequest');
