<?php


namespace Google\Service\AreaInsights;

class Filter extends \Google\Collection
{
  protected $collection_key = 'priceLevels';
  protected $locationFilterType = LocationFilter::class;
  protected $locationFilterDataType = '';
  
  public $operatingStatus;
  
  public $priceLevels;
  protected $ratingFilterType = RatingFilter::class;
  protected $ratingFilterDataType = '';
  protected $typeFilterType = TypeFilter::class;
  protected $typeFilterDataType = '';

  
  public function setLocationFilter(LocationFilter $locationFilter)
  {
    $this->locationFilter = $locationFilter;
  }
  
  public function getLocationFilter()
  {
    return $this->locationFilter;
  }
  
  public function setOperatingStatus($operatingStatus)
  {
    $this->operatingStatus = $operatingStatus;
  }
  
  public function getOperatingStatus()
  {
    return $this->operatingStatus;
  }
  
  public function setPriceLevels($priceLevels)
  {
    $this->priceLevels = $priceLevels;
  }
  
  public function getPriceLevels()
  {
    return $this->priceLevels;
  }
  
  public function setRatingFilter(RatingFilter $ratingFilter)
  {
    $this->ratingFilter = $ratingFilter;
  }
  
  public function getRatingFilter()
  {
    return $this->ratingFilter;
  }
  
  public function setTypeFilter(TypeFilter $typeFilter)
  {
    $this->typeFilter = $typeFilter;
  }
  
  public function getTypeFilter()
  {
    return $this->typeFilter;
  }
}


class_alias(Filter::class, 'Google_Service_AreaInsights_Filter');
