<?php


namespace Google\Service\CloudAlloyDBAdmin;

class AutoScalingConfig extends \Google\Collection
{
  protected $collection_key = 'schedules';
  protected $policyType = Policy::class;
  protected $policyDataType = '';
  protected $schedulesType = Schedule::class;
  protected $schedulesDataType = 'array';

  
  public function setPolicy(Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setSchedules($schedules)
  {
    $this->schedules = $schedules;
  }
  
  public function getSchedules()
  {
    return $this->schedules;
  }
}


class_alias(AutoScalingConfig::class, 'Google_Service_CloudAlloyDBAdmin_AutoScalingConfig');
