<?php


namespace Google\Service\Appengine;

class Runtime extends \Google\Collection
{
  
  public const ENVIRONMENT_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_STANDARD = 'STANDARD';
  
  public const ENVIRONMENT_FLEXIBLE = 'FLEXIBLE';
  
  public const STAGE_RUNTIME_STAGE_UNSPECIFIED = 'RUNTIME_STAGE_UNSPECIFIED';
  
  public const STAGE_DEVELOPMENT = 'DEVELOPMENT';
  
  public const STAGE_ALPHA = 'ALPHA';
  
  public const STAGE_BETA = 'BETA';
  
  public const STAGE_GA = 'GA';
  
  public const STAGE_DEPRECATED = 'DEPRECATED';
  
  public const STAGE_DECOMMISSIONED = 'DECOMMISSIONED';
  
  public const STAGE_END_OF_SUPPORT = 'END_OF_SUPPORT';
  protected $collection_key = 'warnings';
  protected $decommissionedDateType = Date::class;
  protected $decommissionedDateDataType = '';
  protected $deprecationDateType = Date::class;
  protected $deprecationDateDataType = '';
  
  public $displayName;
  protected $endOfSupportDateType = Date::class;
  protected $endOfSupportDateDataType = '';
  
  public $environment;
  
  public $name;
  
  public $stage;
  
  public $supportedOperatingSystems;
  
  public $warnings;

  
  public function setDecommissionedDate(Date $decommissionedDate)
  {
    $this->decommissionedDate = $decommissionedDate;
  }
  
  public function getDecommissionedDate()
  {
    return $this->decommissionedDate;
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
  
  public function setEndOfSupportDate(Date $endOfSupportDate)
  {
    $this->endOfSupportDate = $endOfSupportDate;
  }
  
  public function getEndOfSupportDate()
  {
    return $this->endOfSupportDate;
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
  
  public function setSupportedOperatingSystems($supportedOperatingSystems)
  {
    $this->supportedOperatingSystems = $supportedOperatingSystems;
  }
  
  public function getSupportedOperatingSystems()
  {
    return $this->supportedOperatingSystems;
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


class_alias(Runtime::class, 'Google_Service_Appengine_Runtime');
