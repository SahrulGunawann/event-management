<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchRequestSearchParams extends \Google\Model
{
  protected $boostSpecType = GoogleCloudRetailV2SearchRequestBoostSpec::class;
  protected $boostSpecDataType = '';
  
  public $canonicalFilter;
  
  public $filter;
  
  public $sortBy;

  
  public function setBoostSpec(GoogleCloudRetailV2SearchRequestBoostSpec $boostSpec)
  {
    $this->boostSpec = $boostSpec;
  }
  
  public function getBoostSpec()
  {
    return $this->boostSpec;
  }
  
  public function setCanonicalFilter($canonicalFilter)
  {
    $this->canonicalFilter = $canonicalFilter;
  }
  
  public function getCanonicalFilter()
  {
    return $this->canonicalFilter;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setSortBy($sortBy)
  {
    $this->sortBy = $sortBy;
  }
  
  public function getSortBy()
  {
    return $this->sortBy;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchRequestSearchParams::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchRequestSearchParams');
