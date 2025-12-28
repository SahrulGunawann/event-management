<?php


namespace Google\Service\AndroidEnterprise;

class ManagedConfigurationsSettings extends \Google\Model
{
  
  public $lastUpdatedTimestampMillis;
  
  public $mcmId;
  
  public $name;

  
  public function setLastUpdatedTimestampMillis($lastUpdatedTimestampMillis)
  {
    $this->lastUpdatedTimestampMillis = $lastUpdatedTimestampMillis;
  }
  
  public function getLastUpdatedTimestampMillis()
  {
    return $this->lastUpdatedTimestampMillis;
  }
  
  public function setMcmId($mcmId)
  {
    $this->mcmId = $mcmId;
  }
  
  public function getMcmId()
  {
    return $this->mcmId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ManagedConfigurationsSettings::class, 'Google_Service_AndroidEnterprise_ManagedConfigurationsSettings');
