<?php


namespace Google\Service\ServiceConsumerManagement;

class Usage extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $producerNotificationChannel;
  
  public $requirements;
  protected $rulesType = UsageRule::class;
  protected $rulesDataType = 'array';

  
  public function setProducerNotificationChannel($producerNotificationChannel)
  {
    $this->producerNotificationChannel = $producerNotificationChannel;
  }
  
  public function getProducerNotificationChannel()
  {
    return $this->producerNotificationChannel;
  }
  
  public function setRequirements($requirements)
  {
    $this->requirements = $requirements;
  }
  
  public function getRequirements()
  {
    return $this->requirements;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(Usage::class, 'Google_Service_ServiceConsumerManagement_Usage');
