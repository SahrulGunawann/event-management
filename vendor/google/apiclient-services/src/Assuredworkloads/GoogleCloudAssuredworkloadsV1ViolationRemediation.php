<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ViolationRemediation extends \Google\Collection
{
  
  public const REMEDIATION_TYPE_REMEDIATION_TYPE_UNSPECIFIED = 'REMEDIATION_TYPE_UNSPECIFIED';
  
  public const REMEDIATION_TYPE_REMEDIATION_BOOLEAN_ORG_POLICY_VIOLATION = 'REMEDIATION_BOOLEAN_ORG_POLICY_VIOLATION';
  
  public const REMEDIATION_TYPE_REMEDIATION_LIST_ALLOWED_VALUES_ORG_POLICY_VIOLATION = 'REMEDIATION_LIST_ALLOWED_VALUES_ORG_POLICY_VIOLATION';
  
  public const REMEDIATION_TYPE_REMEDIATION_LIST_DENIED_VALUES_ORG_POLICY_VIOLATION = 'REMEDIATION_LIST_DENIED_VALUES_ORG_POLICY_VIOLATION';
  
  public const REMEDIATION_TYPE_REMEDIATION_RESTRICT_CMEK_CRYPTO_KEY_PROJECTS_ORG_POLICY_VIOLATION = 'REMEDIATION_RESTRICT_CMEK_CRYPTO_KEY_PROJECTS_ORG_POLICY_VIOLATION';
  
  public const REMEDIATION_TYPE_REMEDIATION_RESOURCE_VIOLATION = 'REMEDIATION_RESOURCE_VIOLATION';
  
  public const REMEDIATION_TYPE_REMEDIATION_RESOURCE_VIOLATION_NON_CMEK_SERVICES = 'REMEDIATION_RESOURCE_VIOLATION_NON_CMEK_SERVICES';
  protected $collection_key = 'compliantValues';
  
  public $compliantValues;
  protected $instructionsType = GoogleCloudAssuredworkloadsV1ViolationRemediationInstructions::class;
  protected $instructionsDataType = '';
  
  public $remediationType;

  
  public function setCompliantValues($compliantValues)
  {
    $this->compliantValues = $compliantValues;
  }
  
  public function getCompliantValues()
  {
    return $this->compliantValues;
  }
  
  public function setInstructions(GoogleCloudAssuredworkloadsV1ViolationRemediationInstructions $instructions)
  {
    $this->instructions = $instructions;
  }
  
  public function getInstructions()
  {
    return $this->instructions;
  }
  
  public function setRemediationType($remediationType)
  {
    $this->remediationType = $remediationType;
  }
  
  public function getRemediationType()
  {
    return $this->remediationType;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ViolationRemediation::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ViolationRemediation');
