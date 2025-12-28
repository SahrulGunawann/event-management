<?php


namespace Google\Service\TravelImpactModel;

class ComputeTypicalFlightEmissionsRequest extends \Google\Collection
{
  protected $collection_key = 'markets';
  protected $marketsType = Market::class;
  protected $marketsDataType = 'array';

  
  public function setMarkets($markets)
  {
    $this->markets = $markets;
  }
  
  public function getMarkets()
  {
    return $this->markets;
  }
}


class_alias(ComputeTypicalFlightEmissionsRequest::class, 'Google_Service_TravelImpactModel_ComputeTypicalFlightEmissionsRequest');
