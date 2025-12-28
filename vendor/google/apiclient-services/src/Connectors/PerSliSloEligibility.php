<?php


namespace Google\Service\Connectors;

class PerSliSloEligibility extends \Google\Model
{
  protected $eligibilitiesType = SloEligibility::class;
  protected $eligibilitiesDataType = 'map';

  
  public function setEligibilities($eligibilities)
  {
    $this->eligibilities = $eligibilities;
  }
  
  public function getEligibilities()
  {
    return $this->eligibilities;
  }
}


class_alias(PerSliSloEligibility::class, 'Google_Service_Connectors_PerSliSloEligibility');
