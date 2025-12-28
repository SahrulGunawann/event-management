<?php


namespace Google\Service\Compute;

class SecurityPolicy extends \Google\Collection
{
  public const TYPE_CLOUD_ARMOR = 'CLOUD_ARMOR';
  public const TYPE_CLOUD_ARMOR_EDGE = 'CLOUD_ARMOR_EDGE';
  public const TYPE_CLOUD_ARMOR_NETWORK = 'CLOUD_ARMOR_NETWORK';
  protected $collection_key = 'userDefinedFields';
  protected $adaptiveProtectionConfigType = SecurityPolicyAdaptiveProtectionConfig::class;
  protected $adaptiveProtectionConfigDataType = '';
  protected $advancedOptionsConfigType = SecurityPolicyAdvancedOptionsConfig::class;
  protected $advancedOptionsConfigDataType = '';
  protected $associationsType = SecurityPolicyAssociation::class;
  protected $associationsDataType = 'array';
  
  public $creationTimestamp;
  protected $ddosProtectionConfigType = SecurityPolicyDdosProtectionConfig::class;
  protected $ddosProtectionConfigDataType = '';
  
  public $description;
  
  public $fingerprint;
  
  public $id;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $name;
  
  public $parent;
  protected $recaptchaOptionsConfigType = SecurityPolicyRecaptchaOptionsConfig::class;
  protected $recaptchaOptionsConfigDataType = '';
  
  public $region;
  protected $rulesType = SecurityPolicyRule::class;
  protected $rulesDataType = 'array';
  
  public $selfLink;
  
  public $shortName;
  
  public $type;
  protected $userDefinedFieldsType = SecurityPolicyUserDefinedField::class;
  protected $userDefinedFieldsDataType = 'array';

  
  public function setAdaptiveProtectionConfig(SecurityPolicyAdaptiveProtectionConfig $adaptiveProtectionConfig)
  {
    $this->adaptiveProtectionConfig = $adaptiveProtectionConfig;
  }
  
  public function getAdaptiveProtectionConfig()
  {
    return $this->adaptiveProtectionConfig;
  }
  
  public function setAdvancedOptionsConfig(SecurityPolicyAdvancedOptionsConfig $advancedOptionsConfig)
  {
    $this->advancedOptionsConfig = $advancedOptionsConfig;
  }
  
  public function getAdvancedOptionsConfig()
  {
    return $this->advancedOptionsConfig;
  }
  
  public function setAssociations($associations)
  {
    $this->associations = $associations;
  }
  
  public function getAssociations()
  {
    return $this->associations;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDdosProtectionConfig(SecurityPolicyDdosProtectionConfig $ddosProtectionConfig)
  {
    $this->ddosProtectionConfig = $ddosProtectionConfig;
  }
  
  public function getDdosProtectionConfig()
  {
    return $this->ddosProtectionConfig;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRecaptchaOptionsConfig(SecurityPolicyRecaptchaOptionsConfig $recaptchaOptionsConfig)
  {
    $this->recaptchaOptionsConfig = $recaptchaOptionsConfig;
  }
  
  public function getRecaptchaOptionsConfig()
  {
    return $this->recaptchaOptionsConfig;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserDefinedFields($userDefinedFields)
  {
    $this->userDefinedFields = $userDefinedFields;
  }
  
  public function getUserDefinedFields()
  {
    return $this->userDefinedFields;
  }
}


class_alias(SecurityPolicy::class, 'Google_Service_Compute_SecurityPolicy');
