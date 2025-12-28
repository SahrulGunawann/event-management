<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class ReportPropertyUsageResponse extends \Google\Collection
{
  protected $collection_key = 'propertyUsages';
  protected $billInfoType = BillInfo::class;
  protected $billInfoDataType = '';
  protected $propertyUsagesType = PropertyUsage::class;
  protected $propertyUsagesDataType = 'array';

  
  public function setBillInfo(BillInfo $billInfo)
  {
    $this->billInfo = $billInfo;
  }
  
  public function getBillInfo()
  {
    return $this->billInfo;
  }
  
  public function setPropertyUsages($propertyUsages)
  {
    $this->propertyUsages = $propertyUsages;
  }
  
  public function getPropertyUsages()
  {
    return $this->propertyUsages;
  }
}


class_alias(ReportPropertyUsageResponse::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_ReportPropertyUsageResponse');
