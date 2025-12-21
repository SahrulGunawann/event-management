<?php


namespace Google\Service\AccessContextManager;

class SupportedService extends \Google\Collection
{
  
  public const SERVICE_SUPPORT_STAGE_SERVICE_SUPPORT_STAGE_UNSPECIFIED = 'SERVICE_SUPPORT_STAGE_UNSPECIFIED';
  
  public const SERVICE_SUPPORT_STAGE_GA = 'GA';
  
  public const SERVICE_SUPPORT_STAGE_PREVIEW = 'PREVIEW';
  
  public const SERVICE_SUPPORT_STAGE_DEPRECATED = 'DEPRECATED';
  
  public const SUPPORT_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const SUPPORT_STAGE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const SUPPORT_STAGE_PRELAUNCH = 'PRELAUNCH';
  
  public const SUPPORT_STAGE_EARLY_ACCESS = 'EARLY_ACCESS';
  
  public const SUPPORT_STAGE_ALPHA = 'ALPHA';
  
  public const SUPPORT_STAGE_BETA = 'BETA';
  
  public const SUPPORT_STAGE_GA = 'GA';
  
  public const SUPPORT_STAGE_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'supportedMethods';
  
  public $availableOnRestrictedVip;
  
  public $knownLimitations;
  
  public $name;
  
  public $serviceSupportStage;
  
  public $supportStage;
  protected $supportedMethodsType = MethodSelector::class;
  protected $supportedMethodsDataType = 'array';
  
  public $title;

  
  public function setAvailableOnRestrictedVip($availableOnRestrictedVip)
  {
    $this->availableOnRestrictedVip = $availableOnRestrictedVip;
  }
  
  public function getAvailableOnRestrictedVip()
  {
    return $this->availableOnRestrictedVip;
  }
  
  public function setKnownLimitations($knownLimitations)
  {
    $this->knownLimitations = $knownLimitations;
  }
  
  public function getKnownLimitations()
  {
    return $this->knownLimitations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceSupportStage($serviceSupportStage)
  {
    $this->serviceSupportStage = $serviceSupportStage;
  }
  
  public function getServiceSupportStage()
  {
    return $this->serviceSupportStage;
  }
  
  public function setSupportStage($supportStage)
  {
    $this->supportStage = $supportStage;
  }
  
  public function getSupportStage()
  {
    return $this->supportStage;
  }
  
  public function setSupportedMethods($supportedMethods)
  {
    $this->supportedMethods = $supportedMethods;
  }
  
  public function getSupportedMethods()
  {
    return $this->supportedMethods;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SupportedService::class, 'Google_Service_AccessContextManager_SupportedService');
