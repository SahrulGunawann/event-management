<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswerSelectedAnswer extends \Google\Collection
{
  protected $collection_key = 'productAttributeValues';
  protected $productAttributeValueType = GoogleCloudRetailV2ProductAttributeValue::class;
  protected $productAttributeValueDataType = '';
  protected $productAttributeValuesType = GoogleCloudRetailV2ProductAttributeValue::class;
  protected $productAttributeValuesDataType = 'array';

  
  public function setProductAttributeValue(GoogleCloudRetailV2ProductAttributeValue $productAttributeValue)
  {
    $this->productAttributeValue = $productAttributeValue;
  }
  
  public function getProductAttributeValue()
  {
    return $this->productAttributeValue;
  }
  
  public function setProductAttributeValues($productAttributeValues)
  {
    $this->productAttributeValues = $productAttributeValues;
  }
  
  public function getProductAttributeValues()
  {
    return $this->productAttributeValues;
  }
}


class_alias(GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswerSelectedAnswer::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswerSelectedAnswer');
