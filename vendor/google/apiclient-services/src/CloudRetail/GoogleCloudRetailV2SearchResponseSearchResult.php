<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchResponseSearchResult extends \Google\Collection
{
  protected $collection_key = 'personalLabels';
  
  public $id;
  
  public $matchingVariantCount;
  
  public $matchingVariantFields;
  protected $modelScoresType = GoogleCloudRetailV2DoubleList::class;
  protected $modelScoresDataType = 'map';
  
  public $personalLabels;
  protected $productType = GoogleCloudRetailV2Product::class;
  protected $productDataType = '';
  
  public $variantRollupValues;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMatchingVariantCount($matchingVariantCount)
  {
    $this->matchingVariantCount = $matchingVariantCount;
  }
  
  public function getMatchingVariantCount()
  {
    return $this->matchingVariantCount;
  }
  
  public function setMatchingVariantFields($matchingVariantFields)
  {
    $this->matchingVariantFields = $matchingVariantFields;
  }
  
  public function getMatchingVariantFields()
  {
    return $this->matchingVariantFields;
  }
  
  public function setModelScores($modelScores)
  {
    $this->modelScores = $modelScores;
  }
  
  public function getModelScores()
  {
    return $this->modelScores;
  }
  
  public function setPersonalLabels($personalLabels)
  {
    $this->personalLabels = $personalLabels;
  }
  
  public function getPersonalLabels()
  {
    return $this->personalLabels;
  }
  
  public function setProduct(GoogleCloudRetailV2Product $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setVariantRollupValues($variantRollupValues)
  {
    $this->variantRollupValues = $variantRollupValues;
  }
  
  public function getVariantRollupValues()
  {
    return $this->variantRollupValues;
  }
}


class_alias(GoogleCloudRetailV2SearchResponseSearchResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchResponseSearchResult');
