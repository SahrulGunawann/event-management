<?php


namespace Google\Service\MyBusinessBusinessInformation;

class OpenInfo extends \Google\Model
{
  
  public const STATUS_OPEN_FOR_BUSINESS_UNSPECIFIED = 'OPEN_FOR_BUSINESS_UNSPECIFIED';
  
  public const STATUS_OPEN = 'OPEN';
  
  public const STATUS_CLOSED_PERMANENTLY = 'CLOSED_PERMANENTLY';
  
  public const STATUS_CLOSED_TEMPORARILY = 'CLOSED_TEMPORARILY';
  
  public $canReopen;
  protected $openingDateType = Date::class;
  protected $openingDateDataType = '';
  
  public $status;

  
  public function setCanReopen($canReopen)
  {
    $this->canReopen = $canReopen;
  }
  
  public function getCanReopen()
  {
    return $this->canReopen;
  }
  
  public function setOpeningDate(Date $openingDate)
  {
    $this->openingDate = $openingDate;
  }
  
  public function getOpeningDate()
  {
    return $this->openingDate;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(OpenInfo::class, 'Google_Service_MyBusinessBusinessInformation_OpenInfo');
