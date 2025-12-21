<?php


namespace Google\Service\Connectors;

class ConfigVariableTemplate extends \Google\Collection
{
  protected $collection_key = 'enumOptions';
  protected $authorizationCodeLinkType = AuthorizationCodeLink::class;
  protected $authorizationCodeLinkDataType = '';
  
  public $description;
  
  public $displayName;
  protected $enumOptionsType = EnumOption::class;
  protected $enumOptionsDataType = 'array';
  
  public $key;
  
  public $required;
  protected $roleGrantType = RoleGrant::class;
  protected $roleGrantDataType = '';
  
  public $state;
  
  public $validationRegex;
  
  public $valueType;

  
  public function setAuthorizationCodeLink(AuthorizationCodeLink $authorizationCodeLink)
  {
    $this->authorizationCodeLink = $authorizationCodeLink;
  }
  
  public function getAuthorizationCodeLink()
  {
    return $this->authorizationCodeLink;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnumOptions($enumOptions)
  {
    $this->enumOptions = $enumOptions;
  }
  
  public function getEnumOptions()
  {
    return $this->enumOptions;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setRoleGrant(RoleGrant $roleGrant)
  {
    $this->roleGrant = $roleGrant;
  }
  
  public function getRoleGrant()
  {
    return $this->roleGrant;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setValidationRegex($validationRegex)
  {
    $this->validationRegex = $validationRegex;
  }
  
  public function getValidationRegex()
  {
    return $this->validationRegex;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(ConfigVariableTemplate::class, 'Google_Service_Connectors_ConfigVariableTemplate');
