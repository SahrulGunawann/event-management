<?php


namespace Google\Service\DisplayVideo;

class SearchTargetingOptionsRequest extends \Google\Model
{
  
  public $advertiserId;
  protected $businessChainSearchTermsType = BusinessChainSearchTerms::class;
  protected $businessChainSearchTermsDataType = '';
  protected $geoRegionSearchTermsType = GeoRegionSearchTerms::class;
  protected $geoRegionSearchTermsDataType = '';
  
  public $pageSize;
  
  public $pageToken;
  protected $poiSearchTermsType = PoiSearchTerms::class;
  protected $poiSearchTermsDataType = '';

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setBusinessChainSearchTerms(BusinessChainSearchTerms $businessChainSearchTerms)
  {
    $this->businessChainSearchTerms = $businessChainSearchTerms;
  }
  
  public function getBusinessChainSearchTerms()
  {
    return $this->businessChainSearchTerms;
  }
  
  public function setGeoRegionSearchTerms(GeoRegionSearchTerms $geoRegionSearchTerms)
  {
    $this->geoRegionSearchTerms = $geoRegionSearchTerms;
  }
  
  public function getGeoRegionSearchTerms()
  {
    return $this->geoRegionSearchTerms;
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
  
  public function setPoiSearchTerms(PoiSearchTerms $poiSearchTerms)
  {
    $this->poiSearchTerms = $poiSearchTerms;
  }
  
  public function getPoiSearchTerms()
  {
    return $this->poiSearchTerms;
  }
}


class_alias(SearchTargetingOptionsRequest::class, 'Google_Service_DisplayVideo_SearchTargetingOptionsRequest');
