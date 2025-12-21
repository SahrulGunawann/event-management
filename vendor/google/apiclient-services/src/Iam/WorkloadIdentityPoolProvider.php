<?php


namespace Google\Service\Iam;

class WorkloadIdentityPoolProvider extends \Google\Model
{
  
  public $attributeCondition;
  
  public $attributeMapping;
  protected $awsType = Aws::class;
  protected $awsDataType = '';
  public $aws;
  
  public $description;
  
  public $disabled;
  
  public $displayName;
  
  public $name;
  protected $oidcType = Oidc::class;
  protected $oidcDataType = '';
  public $oidc;
  protected $samlType = Saml::class;
  protected $samlDataType = '';
  public $saml;
  
  public $state;

  
  public function setAttributeCondition($attributeCondition)
  {
    $this->attributeCondition = $attributeCondition;
  }
  
  public function getAttributeCondition()
  {
    return $this->attributeCondition;
  }
  
  public function setAttributeMapping($attributeMapping)
  {
    $this->attributeMapping = $attributeMapping;
  }
  
  public function getAttributeMapping()
  {
    return $this->attributeMapping;
  }
  
  public function setAws(Aws $aws)
  {
    $this->aws = $aws;
  }
  
  public function getAws()
  {
    return $this->aws;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOidc(Oidc $oidc)
  {
    $this->oidc = $oidc;
  }
  
  public function getOidc()
  {
    return $this->oidc;
  }
  
  public function setSaml(Saml $saml)
  {
    $this->saml = $saml;
  }
  
  public function getSaml()
  {
    return $this->saml;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(WorkloadIdentityPoolProvider::class, 'Google_Service_Iam_WorkloadIdentityPoolProvider');
