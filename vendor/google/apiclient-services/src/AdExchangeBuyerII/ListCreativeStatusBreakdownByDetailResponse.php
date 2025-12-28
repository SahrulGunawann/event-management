<?php


namespace Google\Service\AdExchangeBuyerII;

class ListCreativeStatusBreakdownByDetailResponse extends \Google\Collection
{
  
  public const DETAIL_TYPE_DETAIL_TYPE_UNSPECIFIED = 'DETAIL_TYPE_UNSPECIFIED';
  
  public const DETAIL_TYPE_CREATIVE_ATTRIBUTE = 'CREATIVE_ATTRIBUTE';
  
  public const DETAIL_TYPE_VENDOR = 'VENDOR';
  
  public const DETAIL_TYPE_SENSITIVE_CATEGORY = 'SENSITIVE_CATEGORY';
  
  public const DETAIL_TYPE_PRODUCT_CATEGORY = 'PRODUCT_CATEGORY';
  
  public const DETAIL_TYPE_DISAPPROVAL_REASON = 'DISAPPROVAL_REASON';
  
  public const DETAIL_TYPE_POLICY_TOPIC = 'POLICY_TOPIC';
  
  public const DETAIL_TYPE_ATP_VENDOR = 'ATP_VENDOR';
  
  public const DETAIL_TYPE_VENDOR_DOMAIN = 'VENDOR_DOMAIN';
  
  public const DETAIL_TYPE_GVL_ID = 'GVL_ID';
  protected $collection_key = 'filteredBidDetailRows';
  
  public $detailType;
  protected $filteredBidDetailRowsType = FilteredBidDetailRow::class;
  protected $filteredBidDetailRowsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDetailType($detailType)
  {
    $this->detailType = $detailType;
  }
  
  public function getDetailType()
  {
    return $this->detailType;
  }
  
  public function setFilteredBidDetailRows($filteredBidDetailRows)
  {
    $this->filteredBidDetailRows = $filteredBidDetailRows;
  }
  
  public function getFilteredBidDetailRows()
  {
    return $this->filteredBidDetailRows;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCreativeStatusBreakdownByDetailResponse::class, 'Google_Service_AdExchangeBuyerII_ListCreativeStatusBreakdownByDetailResponse');
