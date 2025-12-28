<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3EntityType extends \Google\Collection
{
  
  public const AUTO_EXPANSION_MODE_AUTO_EXPANSION_MODE_UNSPECIFIED = 'AUTO_EXPANSION_MODE_UNSPECIFIED';
  
  public const AUTO_EXPANSION_MODE_AUTO_EXPANSION_MODE_DEFAULT = 'AUTO_EXPANSION_MODE_DEFAULT';
  
  public const KIND_KIND_UNSPECIFIED = 'KIND_UNSPECIFIED';
  
  public const KIND_KIND_MAP = 'KIND_MAP';
  
  public const KIND_KIND_LIST = 'KIND_LIST';
  
  public const KIND_KIND_REGEXP = 'KIND_REGEXP';
  protected $collection_key = 'excludedPhrases';
  
  public $autoExpansionMode;
  
  public $displayName;
  
  public $enableFuzzyExtraction;
  protected $entitiesType = GoogleCloudDialogflowCxV3EntityTypeEntity::class;
  protected $entitiesDataType = 'array';
  protected $excludedPhrasesType = GoogleCloudDialogflowCxV3EntityTypeExcludedPhrase::class;
  protected $excludedPhrasesDataType = 'array';
  
  public $kind;
  
  public $name;
  
  public $redact;

  
  public function setAutoExpansionMode($autoExpansionMode)
  {
    $this->autoExpansionMode = $autoExpansionMode;
  }
  
  public function getAutoExpansionMode()
  {
    return $this->autoExpansionMode;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableFuzzyExtraction($enableFuzzyExtraction)
  {
    $this->enableFuzzyExtraction = $enableFuzzyExtraction;
  }
  
  public function getEnableFuzzyExtraction()
  {
    return $this->enableFuzzyExtraction;
  }
  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setExcludedPhrases($excludedPhrases)
  {
    $this->excludedPhrases = $excludedPhrases;
  }
  
  public function getExcludedPhrases()
  {
    return $this->excludedPhrases;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRedact($redact)
  {
    $this->redact = $redact;
  }
  
  public function getRedact()
  {
    return $this->redact;
  }
}


class_alias(GoogleCloudDialogflowCxV3EntityType::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3EntityType');
