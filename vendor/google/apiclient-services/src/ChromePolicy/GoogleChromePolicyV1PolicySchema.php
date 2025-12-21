<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1PolicySchema extends \Google\Collection
{
  protected $collection_key = 'validTargetResources';
  
  public $accessRestrictions;
  protected $additionalTargetKeyNamesType = GoogleChromePolicyV1AdditionalTargetKeyName::class;
  protected $additionalTargetKeyNamesDataType = 'array';
  
  public $categoryTitle;
  protected $definitionType = Proto2FileDescriptorProto::class;
  protected $definitionDataType = '';
  protected $fieldDescriptionsType = GoogleChromePolicyV1PolicySchemaFieldDescription::class;
  protected $fieldDescriptionsDataType = 'array';
  
  public $name;
  protected $noticesType = GoogleChromePolicyV1PolicySchemaNoticeDescription::class;
  protected $noticesDataType = 'array';
  protected $policyApiLifecycleType = ChromeCrosDpanelAutosettingsProtoPolicyApiLifecycle::class;
  protected $policyApiLifecycleDataType = '';
  protected $policyApiLifeycleType = ChromeCrosDpanelAutosettingsProtoPolicyApiLifecycle::class;
  protected $policyApiLifeycleDataType = '';
  
  public $policyDescription;
  
  public $schemaName;
  
  public $supportUri;
  
  public $validTargetResources;

  
  public function setAccessRestrictions($accessRestrictions)
  {
    $this->accessRestrictions = $accessRestrictions;
  }
  
  public function getAccessRestrictions()
  {
    return $this->accessRestrictions;
  }
  
  public function setAdditionalTargetKeyNames($additionalTargetKeyNames)
  {
    $this->additionalTargetKeyNames = $additionalTargetKeyNames;
  }
  
  public function getAdditionalTargetKeyNames()
  {
    return $this->additionalTargetKeyNames;
  }
  
  public function setCategoryTitle($categoryTitle)
  {
    $this->categoryTitle = $categoryTitle;
  }
  
  public function getCategoryTitle()
  {
    return $this->categoryTitle;
  }
  
  public function setDefinition(Proto2FileDescriptorProto $definition)
  {
    $this->definition = $definition;
  }
  
  public function getDefinition()
  {
    return $this->definition;
  }
  
  public function setFieldDescriptions($fieldDescriptions)
  {
    $this->fieldDescriptions = $fieldDescriptions;
  }
  
  public function getFieldDescriptions()
  {
    return $this->fieldDescriptions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotices($notices)
  {
    $this->notices = $notices;
  }
  
  public function getNotices()
  {
    return $this->notices;
  }
  
  public function setPolicyApiLifecycle(ChromeCrosDpanelAutosettingsProtoPolicyApiLifecycle $policyApiLifecycle)
  {
    $this->policyApiLifecycle = $policyApiLifecycle;
  }
  
  public function getPolicyApiLifecycle()
  {
    return $this->policyApiLifecycle;
  }
  
  public function setPolicyApiLifeycle(ChromeCrosDpanelAutosettingsProtoPolicyApiLifecycle $policyApiLifeycle)
  {
    $this->policyApiLifeycle = $policyApiLifeycle;
  }
  
  public function getPolicyApiLifeycle()
  {
    return $this->policyApiLifeycle;
  }
  
  public function setPolicyDescription($policyDescription)
  {
    $this->policyDescription = $policyDescription;
  }
  
  public function getPolicyDescription()
  {
    return $this->policyDescription;
  }
  
  public function setSchemaName($schemaName)
  {
    $this->schemaName = $schemaName;
  }
  
  public function getSchemaName()
  {
    return $this->schemaName;
  }
  
  public function setSupportUri($supportUri)
  {
    $this->supportUri = $supportUri;
  }
  
  public function getSupportUri()
  {
    return $this->supportUri;
  }
  
  public function setValidTargetResources($validTargetResources)
  {
    $this->validTargetResources = $validTargetResources;
  }
  
  public function getValidTargetResources()
  {
    return $this->validTargetResources;
  }
}


class_alias(GoogleChromePolicyV1PolicySchema::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1PolicySchema');
