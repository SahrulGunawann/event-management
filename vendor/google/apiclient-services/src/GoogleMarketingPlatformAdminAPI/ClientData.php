<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class ClientData extends \Google\Model
{
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  protected $organizationType = Organization::class;
  protected $organizationDataType = '';
  protected $startDateType = Date::class;
  protected $startDateDataType = '';

  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setOrganization(Organization $organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(ClientData::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_ClientData');
