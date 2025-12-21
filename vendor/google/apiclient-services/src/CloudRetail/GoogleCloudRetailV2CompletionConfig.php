<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CompletionConfig extends \Google\Model
{
  protected $allowlistInputConfigType = GoogleCloudRetailV2CompletionDataInputConfig::class;
  protected $allowlistInputConfigDataType = '';
  
  public $autoLearning;
  protected $denylistInputConfigType = GoogleCloudRetailV2CompletionDataInputConfig::class;
  protected $denylistInputConfigDataType = '';
  
  public $lastAllowlistImportOperation;
  
  public $lastDenylistImportOperation;
  
  public $lastSuggestionsImportOperation;
  
  public $matchingOrder;
  
  public $maxSuggestions;
  
  public $minPrefixLength;
  
  public $name;
  protected $suggestionsInputConfigType = GoogleCloudRetailV2CompletionDataInputConfig::class;
  protected $suggestionsInputConfigDataType = '';

  
  public function setAllowlistInputConfig(GoogleCloudRetailV2CompletionDataInputConfig $allowlistInputConfig)
  {
    $this->allowlistInputConfig = $allowlistInputConfig;
  }
  
  public function getAllowlistInputConfig()
  {
    return $this->allowlistInputConfig;
  }
  
  public function setAutoLearning($autoLearning)
  {
    $this->autoLearning = $autoLearning;
  }
  
  public function getAutoLearning()
  {
    return $this->autoLearning;
  }
  
  public function setDenylistInputConfig(GoogleCloudRetailV2CompletionDataInputConfig $denylistInputConfig)
  {
    $this->denylistInputConfig = $denylistInputConfig;
  }
  
  public function getDenylistInputConfig()
  {
    return $this->denylistInputConfig;
  }
  
  public function setLastAllowlistImportOperation($lastAllowlistImportOperation)
  {
    $this->lastAllowlistImportOperation = $lastAllowlistImportOperation;
  }
  
  public function getLastAllowlistImportOperation()
  {
    return $this->lastAllowlistImportOperation;
  }
  
  public function setLastDenylistImportOperation($lastDenylistImportOperation)
  {
    $this->lastDenylistImportOperation = $lastDenylistImportOperation;
  }
  
  public function getLastDenylistImportOperation()
  {
    return $this->lastDenylistImportOperation;
  }
  
  public function setLastSuggestionsImportOperation($lastSuggestionsImportOperation)
  {
    $this->lastSuggestionsImportOperation = $lastSuggestionsImportOperation;
  }
  
  public function getLastSuggestionsImportOperation()
  {
    return $this->lastSuggestionsImportOperation;
  }
  
  public function setMatchingOrder($matchingOrder)
  {
    $this->matchingOrder = $matchingOrder;
  }
  
  public function getMatchingOrder()
  {
    return $this->matchingOrder;
  }
  
  public function setMaxSuggestions($maxSuggestions)
  {
    $this->maxSuggestions = $maxSuggestions;
  }
  
  public function getMaxSuggestions()
  {
    return $this->maxSuggestions;
  }
  
  public function setMinPrefixLength($minPrefixLength)
  {
    $this->minPrefixLength = $minPrefixLength;
  }
  
  public function getMinPrefixLength()
  {
    return $this->minPrefixLength;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSuggestionsInputConfig(GoogleCloudRetailV2CompletionDataInputConfig $suggestionsInputConfig)
  {
    $this->suggestionsInputConfig = $suggestionsInputConfig;
  }
  
  public function getSuggestionsInputConfig()
  {
    return $this->suggestionsInputConfig;
  }
}


class_alias(GoogleCloudRetailV2CompletionConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CompletionConfig');
