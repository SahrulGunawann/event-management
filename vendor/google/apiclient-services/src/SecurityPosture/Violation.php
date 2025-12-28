<?php


namespace Google\Service\SecurityPosture;

class Violation extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_LOW = 'LOW';
  
  public $assetId;
  
  public $nextSteps;
  
  public $policyId;
  
  public $severity;
  protected $violatedAssetType = AssetDetails::class;
  protected $violatedAssetDataType = '';
  protected $violatedPolicyType = PolicyDetails::class;
  protected $violatedPolicyDataType = '';
  protected $violatedPostureType = PostureDetails::class;
  protected $violatedPostureDataType = '';

  
  public function setAssetId($assetId)
  {
    $this->assetId = $assetId;
  }
  
  public function getAssetId()
  {
    return $this->assetId;
  }
  
  public function setNextSteps($nextSteps)
  {
    $this->nextSteps = $nextSteps;
  }
  
  public function getNextSteps()
  {
    return $this->nextSteps;
  }
  
  public function setPolicyId($policyId)
  {
    $this->policyId = $policyId;
  }
  
  public function getPolicyId()
  {
    return $this->policyId;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setViolatedAsset(AssetDetails $violatedAsset)
  {
    $this->violatedAsset = $violatedAsset;
  }
  
  public function getViolatedAsset()
  {
    return $this->violatedAsset;
  }
  
  public function setViolatedPolicy(PolicyDetails $violatedPolicy)
  {
    $this->violatedPolicy = $violatedPolicy;
  }
  
  public function getViolatedPolicy()
  {
    return $this->violatedPolicy;
  }
  
  public function setViolatedPosture(PostureDetails $violatedPosture)
  {
    $this->violatedPosture = $violatedPosture;
  }
  
  public function getViolatedPosture()
  {
    return $this->violatedPosture;
  }
}


class_alias(Violation::class, 'Google_Service_SecurityPosture_Violation');
