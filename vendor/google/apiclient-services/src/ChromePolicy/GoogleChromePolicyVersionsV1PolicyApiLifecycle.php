<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1PolicyApiLifecycle extends \Google\Collection
{
  
  public const POLICY_API_LIFECYCLE_STAGE_API_UNSPECIFIED = 'API_UNSPECIFIED';
  
  public const POLICY_API_LIFECYCLE_STAGE_API_PREVIEW = 'API_PREVIEW';
  
  public const POLICY_API_LIFECYCLE_STAGE_API_DEVELOPMENT = 'API_DEVELOPMENT';
  
  public const POLICY_API_LIFECYCLE_STAGE_API_CURRENT = 'API_CURRENT';
  
  public const POLICY_API_LIFECYCLE_STAGE_API_DEPRECATED = 'API_DEPRECATED';
  protected $collection_key = 'scheduledToDeprecatePolicies';
  
  public $deprecatedInFavorOf;
  
  public $description;
  protected $endSupportType = GoogleTypeDate::class;
  protected $endSupportDataType = '';
  
  public $policyApiLifecycleStage;
  
  public $scheduledToDeprecatePolicies;

  
  public function setDeprecatedInFavorOf($deprecatedInFavorOf)
  {
    $this->deprecatedInFavorOf = $deprecatedInFavorOf;
  }
  
  public function getDeprecatedInFavorOf()
  {
    return $this->deprecatedInFavorOf;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndSupport(GoogleTypeDate $endSupport)
  {
    $this->endSupport = $endSupport;
  }
  
  public function getEndSupport()
  {
    return $this->endSupport;
  }
  
  public function setPolicyApiLifecycleStage($policyApiLifecycleStage)
  {
    $this->policyApiLifecycleStage = $policyApiLifecycleStage;
  }
  
  public function getPolicyApiLifecycleStage()
  {
    return $this->policyApiLifecycleStage;
  }
  
  public function setScheduledToDeprecatePolicies($scheduledToDeprecatePolicies)
  {
    $this->scheduledToDeprecatePolicies = $scheduledToDeprecatePolicies;
  }
  
  public function getScheduledToDeprecatePolicies()
  {
    return $this->scheduledToDeprecatePolicies;
  }
}


class_alias(GoogleChromePolicyVersionsV1PolicyApiLifecycle::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1PolicyApiLifecycle');
