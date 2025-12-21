<?php


namespace Google\Service\CloudAsset;

class OrgPolicyResult extends \Google\Collection
{
  protected $collection_key = 'policyBundle';
  protected $consolidatedPolicyType = AnalyzerOrgPolicy::class;
  protected $consolidatedPolicyDataType = '';
  
  public $folders;
  
  public $organization;
  protected $policyBundleType = AnalyzerOrgPolicy::class;
  protected $policyBundleDataType = 'array';
  
  public $project;

  
  public function setConsolidatedPolicy(AnalyzerOrgPolicy $consolidatedPolicy)
  {
    $this->consolidatedPolicy = $consolidatedPolicy;
  }
  
  public function getConsolidatedPolicy()
  {
    return $this->consolidatedPolicy;
  }
  
  public function setFolders($folders)
  {
    $this->folders = $folders;
  }
  
  public function getFolders()
  {
    return $this->folders;
  }
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setPolicyBundle($policyBundle)
  {
    $this->policyBundle = $policyBundle;
  }
  
  public function getPolicyBundle()
  {
    return $this->policyBundle;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(OrgPolicyResult::class, 'Google_Service_CloudAsset_OrgPolicyResult');
