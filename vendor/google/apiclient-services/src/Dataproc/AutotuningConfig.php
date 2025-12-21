<?php


namespace Google\Service\Dataproc;

class AutotuningConfig extends \Google\Collection
{
  protected $collection_key = 'scenarios';
  
  public $scenarios;

  
  public function setScenarios($scenarios)
  {
    $this->scenarios = $scenarios;
  }
  
  public function getScenarios()
  {
    return $this->scenarios;
  }
}


class_alias(AutotuningConfig::class, 'Google_Service_Dataproc_AutotuningConfig');
