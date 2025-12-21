<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2MitreAttack extends \Google\Collection
{
  
  public const PRIMARY_TACTIC_TACTIC_UNSPECIFIED = 'TACTIC_UNSPECIFIED';
  
  public const PRIMARY_TACTIC_RECONNAISSANCE = 'RECONNAISSANCE';
  
  public const PRIMARY_TACTIC_RESOURCE_DEVELOPMENT = 'RESOURCE_DEVELOPMENT';
  
  public const PRIMARY_TACTIC_INITIAL_ACCESS = 'INITIAL_ACCESS';
  
  public const PRIMARY_TACTIC_EXECUTION = 'EXECUTION';
  
  public const PRIMARY_TACTIC_PERSISTENCE = 'PERSISTENCE';
  
  public const PRIMARY_TACTIC_PRIVILEGE_ESCALATION = 'PRIVILEGE_ESCALATION';
  
  public const PRIMARY_TACTIC_DEFENSE_EVASION = 'DEFENSE_EVASION';
  
  public const PRIMARY_TACTIC_CREDENTIAL_ACCESS = 'CREDENTIAL_ACCESS';
  
  public const PRIMARY_TACTIC_DISCOVERY = 'DISCOVERY';
  
  public const PRIMARY_TACTIC_LATERAL_MOVEMENT = 'LATERAL_MOVEMENT';
  
  public const PRIMARY_TACTIC_COLLECTION = 'COLLECTION';
  
  public const PRIMARY_TACTIC_COMMAND_AND_CONTROL = 'COMMAND_AND_CONTROL';
  
  public const PRIMARY_TACTIC_EXFILTRATION = 'EXFILTRATION';
  
  public const PRIMARY_TACTIC_IMPACT = 'IMPACT';
  protected $collection_key = 'primaryTechniques';
  
  public $additionalTactics;
  
  public $additionalTechniques;
  
  public $primaryTactic;
  
  public $primaryTechniques;
  
  public $version;

  
  public function setAdditionalTactics($additionalTactics)
  {
    $this->additionalTactics = $additionalTactics;
  }
  
  public function getAdditionalTactics()
  {
    return $this->additionalTactics;
  }
  
  public function setAdditionalTechniques($additionalTechniques)
  {
    $this->additionalTechniques = $additionalTechniques;
  }
  
  public function getAdditionalTechniques()
  {
    return $this->additionalTechniques;
  }
  
  public function setPrimaryTactic($primaryTactic)
  {
    $this->primaryTactic = $primaryTactic;
  }
  
  public function getPrimaryTactic()
  {
    return $this->primaryTactic;
  }
  
  public function setPrimaryTechniques($primaryTechniques)
  {
    $this->primaryTechniques = $primaryTechniques;
  }
  
  public function getPrimaryTechniques()
  {
    return $this->primaryTechniques;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudSecuritycenterV2MitreAttack::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2MitreAttack');
