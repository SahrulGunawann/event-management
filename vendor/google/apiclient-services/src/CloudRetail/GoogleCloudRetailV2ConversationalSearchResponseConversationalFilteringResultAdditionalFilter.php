<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResultAdditionalFilter extends \Google\Model
{
  protected $productAttributeValueType = GoogleCloudRetailV2ProductAttributeValue::class;
  protected $productAttributeValueDataType = '';

  
  public function setProductAttributeValue(GoogleCloudRetailV2ProductAttributeValue $productAttributeValue)
  {
    $this->productAttributeValue = $productAttributeValue;
  }
  
  public function getProductAttributeValue()
  {
    return $this->productAttributeValue;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResultAdditionalFilter::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchResponseConversationalFilteringResultAdditionalFilter');
