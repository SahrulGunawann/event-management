<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewIndexConfig extends \Google\Collection
{
  
  public const DISTANCE_MEASURE_TYPE_DISTANCE_MEASURE_TYPE_UNSPECIFIED = 'DISTANCE_MEASURE_TYPE_UNSPECIFIED';
  
  public const DISTANCE_MEASURE_TYPE_SQUARED_L2_DISTANCE = 'SQUARED_L2_DISTANCE';
  
  public const DISTANCE_MEASURE_TYPE_COSINE_DISTANCE = 'COSINE_DISTANCE';
  
  public const DISTANCE_MEASURE_TYPE_DOT_PRODUCT_DISTANCE = 'DOT_PRODUCT_DISTANCE';
  protected $collection_key = 'filterColumns';
  protected $bruteForceConfigType = GoogleCloudAiplatformV1FeatureViewIndexConfigBruteForceConfig::class;
  protected $bruteForceConfigDataType = '';
  
  public $crowdingColumn;
  
  public $distanceMeasureType;
  
  public $embeddingColumn;
  
  public $embeddingDimension;
  
  public $filterColumns;
  protected $treeAhConfigType = GoogleCloudAiplatformV1FeatureViewIndexConfigTreeAHConfig::class;
  protected $treeAhConfigDataType = '';

  
  public function setBruteForceConfig(GoogleCloudAiplatformV1FeatureViewIndexConfigBruteForceConfig $bruteForceConfig)
  {
    $this->bruteForceConfig = $bruteForceConfig;
  }
  
  public function getBruteForceConfig()
  {
    return $this->bruteForceConfig;
  }
  
  public function setCrowdingColumn($crowdingColumn)
  {
    $this->crowdingColumn = $crowdingColumn;
  }
  
  public function getCrowdingColumn()
  {
    return $this->crowdingColumn;
  }
  
  public function setDistanceMeasureType($distanceMeasureType)
  {
    $this->distanceMeasureType = $distanceMeasureType;
  }
  
  public function getDistanceMeasureType()
  {
    return $this->distanceMeasureType;
  }
  
  public function setEmbeddingColumn($embeddingColumn)
  {
    $this->embeddingColumn = $embeddingColumn;
  }
  
  public function getEmbeddingColumn()
  {
    return $this->embeddingColumn;
  }
  
  public function setEmbeddingDimension($embeddingDimension)
  {
    $this->embeddingDimension = $embeddingDimension;
  }
  
  public function getEmbeddingDimension()
  {
    return $this->embeddingDimension;
  }
  
  public function setFilterColumns($filterColumns)
  {
    $this->filterColumns = $filterColumns;
  }
  
  public function getFilterColumns()
  {
    return $this->filterColumns;
  }
  
  public function setTreeAhConfig(GoogleCloudAiplatformV1FeatureViewIndexConfigTreeAHConfig $treeAhConfig)
  {
    $this->treeAhConfig = $treeAhConfig;
  }
  
  public function getTreeAhConfig()
  {
    return $this->treeAhConfig;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewIndexConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewIndexConfig');
