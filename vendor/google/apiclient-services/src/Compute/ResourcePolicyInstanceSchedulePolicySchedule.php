<?php


namespace Google\Service\Compute;

class ResourcePolicyInstanceSchedulePolicySchedule extends \Google\Model
{
  
  public $schedule;

  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
}


class_alias(ResourcePolicyInstanceSchedulePolicySchedule::class, 'Google_Service_Compute_ResourcePolicyInstanceSchedulePolicySchedule');
