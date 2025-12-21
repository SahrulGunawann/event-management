<?php


namespace Google\Service\Compute;

class CalendarModeRecommendation extends \Google\Model
{
  protected $recommendationsPerSpecType = FutureResourcesRecommendation::class;
  protected $recommendationsPerSpecDataType = 'map';

  
  public function setRecommendationsPerSpec($recommendationsPerSpec)
  {
    $this->recommendationsPerSpec = $recommendationsPerSpec;
  }
  
  public function getRecommendationsPerSpec()
  {
    return $this->recommendationsPerSpec;
  }
}


class_alias(CalendarModeRecommendation::class, 'Google_Service_Compute_CalendarModeRecommendation');
