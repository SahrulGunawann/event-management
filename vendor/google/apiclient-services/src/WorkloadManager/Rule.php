<?php


namespace Google\Service\WorkloadManager;

class Rule extends \Google\Collection
{
  
  public const RULE_TYPE_RULE_TYPE_UNSPECIFIED = 'RULE_TYPE_UNSPECIFIED';
  
  public const RULE_TYPE_BASELINE = 'BASELINE';
  
  public const RULE_TYPE_CUSTOM = 'CUSTOM';
  protected $collection_key = 'tags';
  
  public $assetType;
  
  public $description;
  
  public $displayName;
  
  public $errorMessage;
  
  public $name;
  
  public $primaryCategory;
  
  public $remediation;
  
  public $revisionId;
  
  public $ruleType;
  
  public $secondaryCategory;
  
  public $severity;
  
  public $tags;
  
  public $uri;

  
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  
  public function getAssetType()
  {
    return $this->assetType;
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
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryCategory($primaryCategory)
  {
    $this->primaryCategory = $primaryCategory;
  }
  
  public function getPrimaryCategory()
  {
    return $this->primaryCategory;
  }
  
  public function setRemediation($remediation)
  {
    $this->remediation = $remediation;
  }
  
  public function getRemediation()
  {
    return $this->remediation;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRuleType($ruleType)
  {
    $this->ruleType = $ruleType;
  }
  
  public function getRuleType()
  {
    return $this->ruleType;
  }
  
  public function setSecondaryCategory($secondaryCategory)
  {
    $this->secondaryCategory = $secondaryCategory;
  }
  
  public function getSecondaryCategory()
  {
    return $this->secondaryCategory;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(Rule::class, 'Google_Service_WorkloadManager_Rule');
