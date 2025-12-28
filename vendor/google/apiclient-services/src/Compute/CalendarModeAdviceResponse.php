<?php


namespace Google\Service\Compute;

class CalendarModeAdviceResponse extends \Google\Collection
{
  protected $collection_key = 'recommendations';
  protected $recommendationsType = CalendarModeRecommendation::class;
  protected $recommendationsDataType = 'array';

  
  public function setRecommendations($recommendations)
  {
    $this->recommendations = $recommendations;
  }
  
  public function getRecommendations()
  {
    return $this->recommendations;
  }
}


class_alias(CalendarModeAdviceResponse::class, 'Google_Service_Compute_CalendarModeAdviceResponse');
