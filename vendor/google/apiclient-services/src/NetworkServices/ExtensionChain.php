<?php


namespace Google\Service\NetworkServices;

class ExtensionChain extends \Google\Collection
{
  protected $collection_key = 'extensions';
  protected $extensionsType = ExtensionChainExtension::class;
  protected $extensionsDataType = 'array';
  protected $matchConditionType = ExtensionChainMatchCondition::class;
  protected $matchConditionDataType = '';
  
  public $name;

  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
  public function setMatchCondition(ExtensionChainMatchCondition $matchCondition)
  {
    $this->matchCondition = $matchCondition;
  }
  
  public function getMatchCondition()
  {
    return $this->matchCondition;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ExtensionChain::class, 'Google_Service_NetworkServices_ExtensionChain');
