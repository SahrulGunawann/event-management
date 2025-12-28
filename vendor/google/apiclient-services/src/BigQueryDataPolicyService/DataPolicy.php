<?php


namespace Google\Service\BigQueryDataPolicyService;

class DataPolicy extends \Google\Collection
{
  
  public const DATA_POLICY_TYPE_DATA_POLICY_TYPE_UNSPECIFIED = 'DATA_POLICY_TYPE_UNSPECIFIED';
  
  public const DATA_POLICY_TYPE_DATA_MASKING_POLICY = 'DATA_MASKING_POLICY';
  
  public const DATA_POLICY_TYPE_RAW_DATA_ACCESS_POLICY = 'RAW_DATA_ACCESS_POLICY';
  
  public const DATA_POLICY_TYPE_COLUMN_LEVEL_SECURITY_POLICY = 'COLUMN_LEVEL_SECURITY_POLICY';
  
  public const VERSION_VERSION_UNSPECIFIED = 'VERSION_UNSPECIFIED';
  
  public const VERSION_V1 = 'V1';
  
  public const VERSION_V2 = 'V2';
  protected $collection_key = 'grantees';
  protected $dataMaskingPolicyType = DataMaskingPolicy::class;
  protected $dataMaskingPolicyDataType = '';
  
  public $dataPolicyId;
  
  public $dataPolicyType;
  
  public $etag;
  
  public $grantees;
  
  public $name;
  
  public $policyTag;
  
  public $version;

  
  public function setDataMaskingPolicy(DataMaskingPolicy $dataMaskingPolicy)
  {
    $this->dataMaskingPolicy = $dataMaskingPolicy;
  }
  
  public function getDataMaskingPolicy()
  {
    return $this->dataMaskingPolicy;
  }
  
  public function setDataPolicyId($dataPolicyId)
  {
    $this->dataPolicyId = $dataPolicyId;
  }
  
  public function getDataPolicyId()
  {
    return $this->dataPolicyId;
  }
  
  public function setDataPolicyType($dataPolicyType)
  {
    $this->dataPolicyType = $dataPolicyType;
  }
  
  public function getDataPolicyType()
  {
    return $this->dataPolicyType;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGrantees($grantees)
  {
    $this->grantees = $grantees;
  }
  
  public function getGrantees()
  {
    return $this->grantees;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicyTag($policyTag)
  {
    $this->policyTag = $policyTag;
  }
  
  public function getPolicyTag()
  {
    return $this->policyTag;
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


class_alias(DataPolicy::class, 'Google_Service_BigQueryDataPolicyService_DataPolicy');
