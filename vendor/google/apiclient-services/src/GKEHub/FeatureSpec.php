<?php


namespace Google\Service\GKEHub;

class FeatureSpec extends \Google\Model
{
  protected $cloudbuildType = CloudBuildSpec::class;
  protected $cloudbuildDataType = '';
  protected $configmanagementType = ConfigManagementSpec::class;
  protected $configmanagementDataType = '';
  protected $identityserviceType = IdentityServiceSpec::class;
  protected $identityserviceDataType = '';
  protected $originType = Origin::class;
  protected $originDataType = '';
  protected $policycontrollerType = PolicyControllerSpec::class;
  protected $policycontrollerDataType = '';
  protected $rbacrolebindingactuationType = RBACRoleBindingActuationSpec::class;
  protected $rbacrolebindingactuationDataType = '';
  protected $servicemeshType = ServiceMeshSpec::class;
  protected $servicemeshDataType = '';
  protected $workloadcertificateType = WorkloadCertificateSpec::class;
  protected $workloadcertificateDataType = '';

  
  public function setCloudbuild(CloudBuildSpec $cloudbuild)
  {
    $this->cloudbuild = $cloudbuild;
  }
  
  public function getCloudbuild()
  {
    return $this->cloudbuild;
  }
  
  public function setConfigmanagement(ConfigManagementSpec $configmanagement)
  {
    $this->configmanagement = $configmanagement;
  }
  
  public function getConfigmanagement()
  {
    return $this->configmanagement;
  }
  
  public function setIdentityservice(IdentityServiceSpec $identityservice)
  {
    $this->identityservice = $identityservice;
  }
  
  public function getIdentityservice()
  {
    return $this->identityservice;
  }
  
  public function setOrigin(Origin $origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setPolicycontroller(PolicyControllerSpec $policycontroller)
  {
    $this->policycontroller = $policycontroller;
  }
  
  public function getPolicycontroller()
  {
    return $this->policycontroller;
  }
  
  public function setRbacrolebindingactuation(RBACRoleBindingActuationSpec $rbacrolebindingactuation)
  {
    $this->rbacrolebindingactuation = $rbacrolebindingactuation;
  }
  
  public function getRbacrolebindingactuation()
  {
    return $this->rbacrolebindingactuation;
  }
  
  public function setServicemesh(ServiceMeshSpec $servicemesh)
  {
    $this->servicemesh = $servicemesh;
  }
  
  public function getServicemesh()
  {
    return $this->servicemesh;
  }
  
  public function setWorkloadcertificate(WorkloadCertificateSpec $workloadcertificate)
  {
    $this->workloadcertificate = $workloadcertificate;
  }
  
  public function getWorkloadcertificate()
  {
    return $this->workloadcertificate;
  }
}


class_alias(FeatureSpec::class, 'Google_Service_GKEHub_FeatureSpec');
