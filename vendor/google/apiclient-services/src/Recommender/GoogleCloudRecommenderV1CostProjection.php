<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1CostProjection extends \Google\Model
{
  protected $costType = GoogleTypeMoney::class;
  protected $costDataType = '';
  protected $costInLocalCurrencyType = GoogleTypeMoney::class;
  protected $costInLocalCurrencyDataType = '';
  
  public $duration;

  
  public function setCost(GoogleTypeMoney $cost)
  {
    $this->cost = $cost;
  }
  
  public function getCost()
  {
    return $this->cost;
  }
  
  public function setCostInLocalCurrency(GoogleTypeMoney $costInLocalCurrency)
  {
    $this->costInLocalCurrency = $costInLocalCurrency;
  }
  
  public function getCostInLocalCurrency()
  {
    return $this->costInLocalCurrency;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
}


class_alias(GoogleCloudRecommenderV1CostProjection::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1CostProjection');
