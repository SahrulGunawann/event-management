<?php


namespace Google\Service\Compute;

class ResourcePolicyWeeklyCycle extends \Google\Collection
{
  protected $collection_key = 'dayOfWeeks';
  protected $dayOfWeeksType = ResourcePolicyWeeklyCycleDayOfWeek::class;
  protected $dayOfWeeksDataType = 'array';

  
  public function setDayOfWeeks($dayOfWeeks)
  {
    $this->dayOfWeeks = $dayOfWeeks;
  }
  
  public function getDayOfWeeks()
  {
    return $this->dayOfWeeks;
  }
}


class_alias(ResourcePolicyWeeklyCycle::class, 'Google_Service_Compute_ResourcePolicyWeeklyCycle');
