<?php


namespace Google\Service\Bigquery;

class ViewDefinition extends \Google\Collection
{
  protected $collection_key = 'userDefinedFunctionResources';
  protected $foreignDefinitionsType = ForeignViewDefinition::class;
  protected $foreignDefinitionsDataType = 'array';
  protected $privacyPolicyType = PrivacyPolicy::class;
  protected $privacyPolicyDataType = '';
  
  public $query;
  
  public $useExplicitColumnNames;
  
  public $useLegacySql;
  protected $userDefinedFunctionResourcesType = UserDefinedFunctionResource::class;
  protected $userDefinedFunctionResourcesDataType = 'array';

  
  public function setForeignDefinitions($foreignDefinitions)
  {
    $this->foreignDefinitions = $foreignDefinitions;
  }
  
  public function getForeignDefinitions()
  {
    return $this->foreignDefinitions;
  }
  
  public function setPrivacyPolicy(PrivacyPolicy $privacyPolicy)
  {
    $this->privacyPolicy = $privacyPolicy;
  }
  
  public function getPrivacyPolicy()
  {
    return $this->privacyPolicy;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setUseExplicitColumnNames($useExplicitColumnNames)
  {
    $this->useExplicitColumnNames = $useExplicitColumnNames;
  }
  
  public function getUseExplicitColumnNames()
  {
    return $this->useExplicitColumnNames;
  }
  
  public function setUseLegacySql($useLegacySql)
  {
    $this->useLegacySql = $useLegacySql;
  }
  
  public function getUseLegacySql()
  {
    return $this->useLegacySql;
  }
  
  public function setUserDefinedFunctionResources($userDefinedFunctionResources)
  {
    $this->userDefinedFunctionResources = $userDefinedFunctionResources;
  }
  
  public function getUserDefinedFunctionResources()
  {
    return $this->userDefinedFunctionResources;
  }
}


class_alias(ViewDefinition::class, 'Google_Service_Bigquery_ViewDefinition');
