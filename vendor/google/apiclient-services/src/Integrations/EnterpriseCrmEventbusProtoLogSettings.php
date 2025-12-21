<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoLogSettings extends \Google\Model
{
  public const SEED_PERIOD_SEED_PERIOD_UNSPECIFIED = 'SEED_PERIOD_UNSPECIFIED';
  
  public const SEED_PERIOD_DAY = 'DAY';
  
  public const SEED_PERIOD_WEEK = 'WEEK';
  
  public const SEED_PERIOD_MONTH = 'MONTH';
  public const SEED_SCOPE_SEED_SCOPE_UNSPECIFIED = 'SEED_SCOPE_UNSPECIFIED';
  
  public const SEED_SCOPE_EVENT_NAME = 'EVENT_NAME';
  
  public const SEED_SCOPE_TIME_PERIOD = 'TIME_PERIOD';
  
  public const SEED_SCOPE_PARAM_NAME = 'PARAM_NAME';
  
  public $logFieldName;
  
  public $seedPeriod;
  
  public $seedScope;

  
  public function setLogFieldName($logFieldName)
  {
    $this->logFieldName = $logFieldName;
  }
  
  public function getLogFieldName()
  {
    return $this->logFieldName;
  }
  
  public function setSeedPeriod($seedPeriod)
  {
    $this->seedPeriod = $seedPeriod;
  }
  
  public function getSeedPeriod()
  {
    return $this->seedPeriod;
  }
  
  public function setSeedScope($seedScope)
  {
    $this->seedScope = $seedScope;
  }
  
  public function getSeedScope()
  {
    return $this->seedScope;
  }
}


class_alias(EnterpriseCrmEventbusProtoLogSettings::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoLogSettings');
