<?php


namespace Google\Service\CloudFunctions;

class Runtime extends \Google\Collection
{
  
  public const ENVIRONMENT_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_GEN_1 = 'GEN_1';
  
  public const ENVIRONMENT_GEN_2 = 'GEN_2';
  
  public const STAGE_RUNTIME_STAGE_UNSPECIFIED = 'RUNTIME_STAGE_UNSPECIFIED';
  
  public const STAGE_DEVELOPMENT = 'DEVELOPMENT';
  
  public const STAGE_ALPHA = 'ALPHA';
  
  public const STAGE_BETA = 'BETA';
  
  public const STAGE_GA = 'GA';
  
  public const STAGE_DEPRECATED = 'DEPRECATED';
  
  public const STAGE_DECOMMISSIONED = 'DECOMMISSIONED';
  protected $collection_key = 'warnings';
  protected $decommissionDateType = Date::class;
  protected $decommissionDateDataType = '';
  protected $deprecationDateType = Date::class;
  protected $deprecationDateDataType = '';
  
  public $displayName;
  
  public $environment;
  
  public $name;
  
  public $stage;
  
  public $warnings;

  
  public function setDecommissionDate(Date $decommissionDate)
  {
    $this->decommissionDate = $decommissionDate;
  }
  
  public function getDecommissionDate()
  {
    return $this->decommissionDate;
  }
  
  public function setDeprecationDate(Date $deprecationDate)
  {
    $this->deprecationDate = $deprecationDate;
  }
  
  public function getDeprecationDate()
  {
    return $this->deprecationDate;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(Runtime::class, 'Google_Service_CloudFunctions_Runtime');
