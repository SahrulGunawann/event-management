<?php


namespace Google\Service\CloudSearch;

class SearchApplication extends \Google\Collection
{
  protected $collection_key = 'sourceConfig';
  protected $dataSourceRestrictionsType = DataSourceRestriction::class;
  protected $dataSourceRestrictionsDataType = 'array';
  protected $defaultFacetOptionsType = FacetOptions::class;
  protected $defaultFacetOptionsDataType = 'array';
  protected $defaultSortOptionsType = SortOptions::class;
  protected $defaultSortOptionsDataType = '';
  
  public $displayName;
  
  public $enableAuditLog;
  
  public $name;
  
  public $operationIds;
  protected $queryInterpretationConfigType = QueryInterpretationConfig::class;
  protected $queryInterpretationConfigDataType = '';
  
  public $returnResultThumbnailUrls;
  protected $scoringConfigType = ScoringConfig::class;
  protected $scoringConfigDataType = '';
  protected $sourceConfigType = SourceConfig::class;
  protected $sourceConfigDataType = 'array';

  
  public function setDataSourceRestrictions($dataSourceRestrictions)
  {
    $this->dataSourceRestrictions = $dataSourceRestrictions;
  }
  
  public function getDataSourceRestrictions()
  {
    return $this->dataSourceRestrictions;
  }
  
  public function setDefaultFacetOptions($defaultFacetOptions)
  {
    $this->defaultFacetOptions = $defaultFacetOptions;
  }
  
  public function getDefaultFacetOptions()
  {
    return $this->defaultFacetOptions;
  }
  
  public function setDefaultSortOptions(SortOptions $defaultSortOptions)
  {
    $this->defaultSortOptions = $defaultSortOptions;
  }
  
  public function getDefaultSortOptions()
  {
    return $this->defaultSortOptions;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableAuditLog($enableAuditLog)
  {
    $this->enableAuditLog = $enableAuditLog;
  }
  
  public function getEnableAuditLog()
  {
    return $this->enableAuditLog;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperationIds($operationIds)
  {
    $this->operationIds = $operationIds;
  }
  
  public function getOperationIds()
  {
    return $this->operationIds;
  }
  
  public function setQueryInterpretationConfig(QueryInterpretationConfig $queryInterpretationConfig)
  {
    $this->queryInterpretationConfig = $queryInterpretationConfig;
  }
  
  public function getQueryInterpretationConfig()
  {
    return $this->queryInterpretationConfig;
  }
  
  public function setReturnResultThumbnailUrls($returnResultThumbnailUrls)
  {
    $this->returnResultThumbnailUrls = $returnResultThumbnailUrls;
  }
  
  public function getReturnResultThumbnailUrls()
  {
    return $this->returnResultThumbnailUrls;
  }
  
  public function setScoringConfig(ScoringConfig $scoringConfig)
  {
    $this->scoringConfig = $scoringConfig;
  }
  
  public function getScoringConfig()
  {
    return $this->scoringConfig;
  }
  
  public function setSourceConfig($sourceConfig)
  {
    $this->sourceConfig = $sourceConfig;
  }
  
  public function getSourceConfig()
  {
    return $this->sourceConfig;
  }
}


class_alias(SearchApplication::class, 'Google_Service_CloudSearch_SearchApplication');
