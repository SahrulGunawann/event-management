<?php


namespace Google\Service\PaymentsResellerSubscription;

class FindEligiblePromotionsRequest extends \Google\Model
{
  
  public $filter;
  
  public $pageSize;
  
  public $pageToken;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
}


class_alias(FindEligiblePromotionsRequest::class, 'Google_Service_PaymentsResellerSubscription_FindEligiblePromotionsRequest');
