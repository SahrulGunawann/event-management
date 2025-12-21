<?php


namespace Google\Service\AreaInsights;

class ComputeInsightsResponse extends \Google\Collection
{
  protected $collection_key = 'placeInsights';
  
  public $count;
  protected $placeInsightsType = PlaceInsight::class;
  protected $placeInsightsDataType = 'array';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setPlaceInsights($placeInsights)
  {
    $this->placeInsights = $placeInsights;
  }
  
  public function getPlaceInsights()
  {
    return $this->placeInsights;
  }
}


class_alias(ComputeInsightsResponse::class, 'Google_Service_AreaInsights_ComputeInsightsResponse');
