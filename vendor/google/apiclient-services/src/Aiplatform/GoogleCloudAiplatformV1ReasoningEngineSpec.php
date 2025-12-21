<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineSpec extends \Google\Collection
{
  
  public const IDENTITY_TYPE_IDENTITY_TYPE_UNSPECIFIED = 'IDENTITY_TYPE_UNSPECIFIED';
  
  public const IDENTITY_TYPE_SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';
  
  public const IDENTITY_TYPE_AGENT_IDENTITY = 'AGENT_IDENTITY';
  protected $collection_key = 'classMethods';
  
  public $agentFramework;
  
  public $classMethods;
  protected $deploymentSpecType = GoogleCloudAiplatformV1ReasoningEngineSpecDeploymentSpec::class;
  protected $deploymentSpecDataType = '';
  
  public $effectiveIdentity;
  
  public $identityType;
  protected $packageSpecType = GoogleCloudAiplatformV1ReasoningEngineSpecPackageSpec::class;
  protected $packageSpecDataType = '';
  
  public $serviceAccount;
  protected $sourceCodeSpecType = GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpec::class;
  protected $sourceCodeSpecDataType = '';

  
  public function setAgentFramework($agentFramework)
  {
    $this->agentFramework = $agentFramework;
  }
  
  public function getAgentFramework()
  {
    return $this->agentFramework;
  }
  
  public function setClassMethods($classMethods)
  {
    $this->classMethods = $classMethods;
  }
  
  public function getClassMethods()
  {
    return $this->classMethods;
  }
  
  public function setDeploymentSpec(GoogleCloudAiplatformV1ReasoningEngineSpecDeploymentSpec $deploymentSpec)
  {
    $this->deploymentSpec = $deploymentSpec;
  }
  
  public function getDeploymentSpec()
  {
    return $this->deploymentSpec;
  }
  
  public function setEffectiveIdentity($effectiveIdentity)
  {
    $this->effectiveIdentity = $effectiveIdentity;
  }
  
  public function getEffectiveIdentity()
  {
    return $this->effectiveIdentity;
  }
  
  public function setIdentityType($identityType)
  {
    $this->identityType = $identityType;
  }
  
  public function getIdentityType()
  {
    return $this->identityType;
  }
  
  public function setPackageSpec(GoogleCloudAiplatformV1ReasoningEngineSpecPackageSpec $packageSpec)
  {
    $this->packageSpec = $packageSpec;
  }
  
  public function getPackageSpec()
  {
    return $this->packageSpec;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSourceCodeSpec(GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpec $sourceCodeSpec)
  {
    $this->sourceCodeSpec = $sourceCodeSpec;
  }
  
  public function getSourceCodeSpec()
  {
    return $this->sourceCodeSpec;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineSpec');
