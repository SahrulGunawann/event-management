<?php


namespace Google\Service\Reports;

class ActivityNetworkInfo extends \Google\Collection
{
  protected $collection_key = 'ipAsn';
  
  public $ipAsn;
  
  public $regionCode;
  
  public $subdivisionCode;

  
  public function setIpAsn($ipAsn)
  {
    $this->ipAsn = $ipAsn;
  }
  
  public function getIpAsn()
  {
    return $this->ipAsn;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setSubdivisionCode($subdivisionCode)
  {
    $this->subdivisionCode = $subdivisionCode;
  }
  
  public function getSubdivisionCode()
  {
    return $this->subdivisionCode;
  }
}


class_alias(ActivityNetworkInfo::class, 'Google_Service_Reports_ActivityNetworkInfo');
