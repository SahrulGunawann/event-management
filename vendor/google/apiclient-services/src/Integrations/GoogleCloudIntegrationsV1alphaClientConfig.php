<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaClientConfig extends \Google\Model
{
  
  public const BILLING_TYPE_BILLING_TYPE_UNSPECIFIED = 'BILLING_TYPE_UNSPECIFIED';
  
  public const BILLING_TYPE_BILLING_TYPE_APIGEE_TRIALS = 'BILLING_TYPE_APIGEE_TRIALS';
  
  public const BILLING_TYPE_BILLING_TYPE_APIGEE_SUBSCRIPTION = 'BILLING_TYPE_APIGEE_SUBSCRIPTION';
  
  public const BILLING_TYPE_BILLING_TYPE_PAYG = 'BILLING_TYPE_PAYG';
  
  public const CLIENT_STATE_CLIENT_STATE_UNSPECIFIED = 'CLIENT_STATE_UNSPECIFIED';
  
  public const CLIENT_STATE_CLIENT_STATE_ACTIVE = 'CLIENT_STATE_ACTIVE';
  
  public const CLIENT_STATE_CLIENT_STATE_DISABLED = 'CLIENT_STATE_DISABLED';
  
  public $billingType;
  
  public $clientState;
  protected $cloudKmsConfigType = GoogleCloudIntegrationsV1alphaCloudKmsConfig::class;
  protected $cloudKmsConfigDataType = '';
  
  public $createTime;
  protected $customerConfigType = GoogleCloudIntegrationsV1alphaCustomerConfig::class;
  protected $customerConfigDataType = '';
  
  public $description;
  
  public $enableHttpCall;
  
  public $enableInternalIp;
  
  public $enableManagedAiFeatures;
  
  public $enableVariableMasking;
  
  public $id;
  
  public $isGmek;
  
  public $p4ServiceAccount;
  
  public $projectId;
  
  public $region;
  
  public $runAsServiceAccount;

  
  public function setBillingType($billingType)
  {
    $this->billingType = $billingType;
  }
  
  public function getBillingType()
  {
    return $this->billingType;
  }
  
  public function setClientState($clientState)
  {
    $this->clientState = $clientState;
  }
  
  public function getClientState()
  {
    return $this->clientState;
  }
  
  public function setCloudKmsConfig(GoogleCloudIntegrationsV1alphaCloudKmsConfig $cloudKmsConfig)
  {
    $this->cloudKmsConfig = $cloudKmsConfig;
  }
  
  public function getCloudKmsConfig()
  {
    return $this->cloudKmsConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomerConfig(GoogleCloudIntegrationsV1alphaCustomerConfig $customerConfig)
  {
    $this->customerConfig = $customerConfig;
  }
  
  public function getCustomerConfig()
  {
    return $this->customerConfig;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnableHttpCall($enableHttpCall)
  {
    $this->enableHttpCall = $enableHttpCall;
  }
  
  public function getEnableHttpCall()
  {
    return $this->enableHttpCall;
  }
  
  public function setEnableInternalIp($enableInternalIp)
  {
    $this->enableInternalIp = $enableInternalIp;
  }
  
  public function getEnableInternalIp()
  {
    return $this->enableInternalIp;
  }
  
  public function setEnableManagedAiFeatures($enableManagedAiFeatures)
  {
    $this->enableManagedAiFeatures = $enableManagedAiFeatures;
  }
  
  public function getEnableManagedAiFeatures()
  {
    return $this->enableManagedAiFeatures;
  }
  
  public function setEnableVariableMasking($enableVariableMasking)
  {
    $this->enableVariableMasking = $enableVariableMasking;
  }
  
  public function getEnableVariableMasking()
  {
    return $this->enableVariableMasking;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsGmek($isGmek)
  {
    $this->isGmek = $isGmek;
  }
  
  public function getIsGmek()
  {
    return $this->isGmek;
  }
  
  public function setP4ServiceAccount($p4ServiceAccount)
  {
    $this->p4ServiceAccount = $p4ServiceAccount;
  }
  
  public function getP4ServiceAccount()
  {
    return $this->p4ServiceAccount;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRunAsServiceAccount($runAsServiceAccount)
  {
    $this->runAsServiceAccount = $runAsServiceAccount;
  }
  
  public function getRunAsServiceAccount()
  {
    return $this->runAsServiceAccount;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaClientConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaClientConfig');
