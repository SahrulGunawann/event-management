<?php


namespace Google\Service\AdExchangeBuyer;

class PublisherProvidedForecast extends \Google\Collection
{
  protected $collection_key = 'dimensions';
  protected $dimensionsType = Dimension::class;
  protected $dimensionsDataType = 'array';
  public $weeklyImpressions;
  public $weeklyUniques;

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  public function setWeeklyImpressions($weeklyImpressions)
  {
    $this->weeklyImpressions = $weeklyImpressions;
  }
  public function getWeeklyImpressions()
  {
    return $this->weeklyImpressions;
  }
  public function setWeeklyUniques($weeklyUniques)
  {
    $this->weeklyUniques = $weeklyUniques;
  }
  public function getWeeklyUniques()
  {
    return $this->weeklyUniques;
  }
}


class_alias(PublisherProvidedForecast::class, 'Google_Service_AdExchangeBuyer_PublisherProvidedForecast');
