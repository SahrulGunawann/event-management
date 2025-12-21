<?php


namespace Google\Service\DisplayVideo;

class BusinessChainSearchTerms extends \Google\Model
{
  
  public $businessChainQuery;
  
  public $regionQuery;

  
  public function setBusinessChainQuery($businessChainQuery)
  {
    $this->businessChainQuery = $businessChainQuery;
  }
  
  public function getBusinessChainQuery()
  {
    return $this->businessChainQuery;
  }
  
  public function setRegionQuery($regionQuery)
  {
    $this->regionQuery = $regionQuery;
  }
  
  public function getRegionQuery()
  {
    return $this->regionQuery;
  }
}


class_alias(BusinessChainSearchTerms::class, 'Google_Service_DisplayVideo_BusinessChainSearchTerms');
