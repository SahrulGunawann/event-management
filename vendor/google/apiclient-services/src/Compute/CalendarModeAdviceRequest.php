<?php


namespace Google\Service\Compute;

class CalendarModeAdviceRequest extends \Google\Model
{
  protected $futureResourcesSpecsType = FutureResourcesSpec::class;
  protected $futureResourcesSpecsDataType = 'map';

  
  public function setFutureResourcesSpecs($futureResourcesSpecs)
  {
    $this->futureResourcesSpecs = $futureResourcesSpecs;
  }
  
  public function getFutureResourcesSpecs()
  {
    return $this->futureResourcesSpecs;
  }
}


class_alias(CalendarModeAdviceRequest::class, 'Google_Service_Compute_CalendarModeAdviceRequest');
