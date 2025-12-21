<?php


namespace Google\Service\RealTimeBidding;

class UrlRestriction extends \Google\Model
{
  
  public const RESTRICTION_TYPE_RESTRICTION_TYPE_UNSPECIFIED = 'RESTRICTION_TYPE_UNSPECIFIED';
  
  public const RESTRICTION_TYPE_CONTAINS = 'CONTAINS';
  
  public const RESTRICTION_TYPE_EQUALS = 'EQUALS';
  
  public const RESTRICTION_TYPE_STARTS_WITH = 'STARTS_WITH';
  
  public const RESTRICTION_TYPE_ENDS_WITH = 'ENDS_WITH';
  
  public const RESTRICTION_TYPE_DOES_NOT_EQUAL = 'DOES_NOT_EQUAL';
  
  public const RESTRICTION_TYPE_DOES_NOT_CONTAIN = 'DOES_NOT_CONTAIN';
  
  public const RESTRICTION_TYPE_DOES_NOT_START_WITH = 'DOES_NOT_START_WITH';
  
  public const RESTRICTION_TYPE_DOES_NOT_END_WITH = 'DOES_NOT_END_WITH';
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  
  public $restrictionType;
  protected $startDateType = Date::class;
  protected $startDateDataType = '';
  
  public $url;

  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setRestrictionType($restrictionType)
  {
    $this->restrictionType = $restrictionType;
  }
  
  public function getRestrictionType()
  {
    return $this->restrictionType;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(UrlRestriction::class, 'Google_Service_RealTimeBidding_UrlRestriction');
