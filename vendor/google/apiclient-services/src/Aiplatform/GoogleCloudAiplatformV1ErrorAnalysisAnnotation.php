<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ErrorAnalysisAnnotation extends \Google\Collection
{
  
  public const QUERY_TYPE_QUERY_TYPE_UNSPECIFIED = 'QUERY_TYPE_UNSPECIFIED';
  
  public const QUERY_TYPE_ALL_SIMILAR = 'ALL_SIMILAR';
  
  public const QUERY_TYPE_SAME_CLASS_SIMILAR = 'SAME_CLASS_SIMILAR';
  
  public const QUERY_TYPE_SAME_CLASS_DISSIMILAR = 'SAME_CLASS_DISSIMILAR';
  protected $collection_key = 'attributedItems';
  protected $attributedItemsType = GoogleCloudAiplatformV1ErrorAnalysisAnnotationAttributedItem::class;
  protected $attributedItemsDataType = 'array';
  
  public $outlierScore;
  
  public $outlierThreshold;
  
  public $queryType;

  
  public function setAttributedItems($attributedItems)
  {
    $this->attributedItems = $attributedItems;
  }
  
  public function getAttributedItems()
  {
    return $this->attributedItems;
  }
  public function setOutlierScore($outlierScore)
  {
    $this->outlierScore = $outlierScore;
  }
  public function getOutlierScore()
  {
    return $this->outlierScore;
  }
  public function setOutlierThreshold($outlierThreshold)
  {
    $this->outlierThreshold = $outlierThreshold;
  }
  public function getOutlierThreshold()
  {
    return $this->outlierThreshold;
  }
  
  public function setQueryType($queryType)
  {
    $this->queryType = $queryType;
  }
  
  public function getQueryType()
  {
    return $this->queryType;
  }
}


class_alias(GoogleCloudAiplatformV1ErrorAnalysisAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ErrorAnalysisAnnotation');
