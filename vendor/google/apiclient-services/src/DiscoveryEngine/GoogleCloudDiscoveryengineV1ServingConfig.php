<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ServingConfig extends \Google\Collection
{
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_UNSPECIFIED = 'SOLUTION_TYPE_UNSPECIFIED';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_RECOMMENDATION = 'SOLUTION_TYPE_RECOMMENDATION';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_SEARCH = 'SOLUTION_TYPE_SEARCH';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_CHAT = 'SOLUTION_TYPE_CHAT';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_GENERATIVE_CHAT = 'SOLUTION_TYPE_GENERATIVE_CHAT';
  protected $collection_key = 'synonymsControlIds';
  protected $answerGenerationSpecType = GoogleCloudDiscoveryengineV1AnswerGenerationSpec::class;
  protected $answerGenerationSpecDataType = '';
  
  public $boostControlIds;
  
  public $createTime;
  
  public $displayName;
  
  public $dissociateControlIds;
  
  public $diversityLevel;
  
  public $filterControlIds;
  protected $genericConfigType = GoogleCloudDiscoveryengineV1ServingConfigGenericConfig::class;
  protected $genericConfigDataType = '';
  
  public $ignoreControlIds;
  protected $mediaConfigType = GoogleCloudDiscoveryengineV1ServingConfigMediaConfig::class;
  protected $mediaConfigDataType = '';
  
  public $modelId;
  
  public $name;
  
  public $onewaySynonymsControlIds;
  
  public $promoteControlIds;
  
  public $rankingExpression;
  
  public $redirectControlIds;
  
  public $replacementControlIds;
  
  public $solutionType;
  
  public $synonymsControlIds;
  
  public $updateTime;

  
  public function setAnswerGenerationSpec(GoogleCloudDiscoveryengineV1AnswerGenerationSpec $answerGenerationSpec)
  {
    $this->answerGenerationSpec = $answerGenerationSpec;
  }
  
  public function getAnswerGenerationSpec()
  {
    return $this->answerGenerationSpec;
  }
  
  public function setBoostControlIds($boostControlIds)
  {
    $this->boostControlIds = $boostControlIds;
  }
  
  public function getBoostControlIds()
  {
    return $this->boostControlIds;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDissociateControlIds($dissociateControlIds)
  {
    $this->dissociateControlIds = $dissociateControlIds;
  }
  
  public function getDissociateControlIds()
  {
    return $this->dissociateControlIds;
  }
  
  public function setDiversityLevel($diversityLevel)
  {
    $this->diversityLevel = $diversityLevel;
  }
  
  public function getDiversityLevel()
  {
    return $this->diversityLevel;
  }
  
  public function setFilterControlIds($filterControlIds)
  {
    $this->filterControlIds = $filterControlIds;
  }
  
  public function getFilterControlIds()
  {
    return $this->filterControlIds;
  }
  
  public function setGenericConfig(GoogleCloudDiscoveryengineV1ServingConfigGenericConfig $genericConfig)
  {
    $this->genericConfig = $genericConfig;
  }
  
  public function getGenericConfig()
  {
    return $this->genericConfig;
  }
  
  public function setIgnoreControlIds($ignoreControlIds)
  {
    $this->ignoreControlIds = $ignoreControlIds;
  }
  
  public function getIgnoreControlIds()
  {
    return $this->ignoreControlIds;
  }
  
  public function setMediaConfig(GoogleCloudDiscoveryengineV1ServingConfigMediaConfig $mediaConfig)
  {
    $this->mediaConfig = $mediaConfig;
  }
  
  public function getMediaConfig()
  {
    return $this->mediaConfig;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnewaySynonymsControlIds($onewaySynonymsControlIds)
  {
    $this->onewaySynonymsControlIds = $onewaySynonymsControlIds;
  }
  
  public function getOnewaySynonymsControlIds()
  {
    return $this->onewaySynonymsControlIds;
  }
  
  public function setPromoteControlIds($promoteControlIds)
  {
    $this->promoteControlIds = $promoteControlIds;
  }
  
  public function getPromoteControlIds()
  {
    return $this->promoteControlIds;
  }
  
  public function setRankingExpression($rankingExpression)
  {
    $this->rankingExpression = $rankingExpression;
  }
  
  public function getRankingExpression()
  {
    return $this->rankingExpression;
  }
  
  public function setRedirectControlIds($redirectControlIds)
  {
    $this->redirectControlIds = $redirectControlIds;
  }
  
  public function getRedirectControlIds()
  {
    return $this->redirectControlIds;
  }
  
  public function setReplacementControlIds($replacementControlIds)
  {
    $this->replacementControlIds = $replacementControlIds;
  }
  
  public function getReplacementControlIds()
  {
    return $this->replacementControlIds;
  }
  
  public function setSolutionType($solutionType)
  {
    $this->solutionType = $solutionType;
  }
  
  public function getSolutionType()
  {
    return $this->solutionType;
  }
  
  public function setSynonymsControlIds($synonymsControlIds)
  {
    $this->synonymsControlIds = $synonymsControlIds;
  }
  
  public function getSynonymsControlIds()
  {
    return $this->synonymsControlIds;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ServingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ServingConfig');
