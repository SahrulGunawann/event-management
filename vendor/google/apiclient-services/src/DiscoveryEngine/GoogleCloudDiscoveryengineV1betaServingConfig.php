<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaServingConfig extends \Google\Collection
{
  protected $collection_key = 'synonymsControlIds';
  
  public $boostControlIds;
  
  public $createTime;
  
  public $displayName;
  
  public $dissociateControlIds;
  
  public $diversityLevel;
  protected $embeddingConfigType = GoogleCloudDiscoveryengineV1betaEmbeddingConfig::class;
  protected $embeddingConfigDataType = '';
  
  public $filterControlIds;
  protected $genericConfigType = GoogleCloudDiscoveryengineV1betaServingConfigGenericConfig::class;
  protected $genericConfigDataType = '';
  
  public $ignoreControlIds;
  protected $mediaConfigType = GoogleCloudDiscoveryengineV1betaServingConfigMediaConfig::class;
  protected $mediaConfigDataType = '';
  
  public $modelId;
  
  public $name;
  
  public $onewaySynonymsControlIds;
  
  public $rankingExpression;
  
  public $redirectControlIds;
  
  public $replacementControlIds;
  
  public $solutionType;
  
  public $synonymsControlIds;
  
  public $updateTime;

  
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
  
  public function setEmbeddingConfig(GoogleCloudDiscoveryengineV1betaEmbeddingConfig $embeddingConfig)
  {
    $this->embeddingConfig = $embeddingConfig;
  }
  
  public function getEmbeddingConfig()
  {
    return $this->embeddingConfig;
  }
  
  public function setFilterControlIds($filterControlIds)
  {
    $this->filterControlIds = $filterControlIds;
  }
  
  public function getFilterControlIds()
  {
    return $this->filterControlIds;
  }
  
  public function setGenericConfig(GoogleCloudDiscoveryengineV1betaServingConfigGenericConfig $genericConfig)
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
  
  public function setMediaConfig(GoogleCloudDiscoveryengineV1betaServingConfigMediaConfig $mediaConfig)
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


class_alias(GoogleCloudDiscoveryengineV1betaServingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaServingConfig');
