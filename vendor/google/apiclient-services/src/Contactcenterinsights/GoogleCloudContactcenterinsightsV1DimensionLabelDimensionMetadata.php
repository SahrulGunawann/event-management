<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1DimensionLabelDimensionMetadata extends \Google\Model
{
  
  public $labelKey;
  
  public $labelValue;

  
  public function setLabelKey($labelKey)
  {
    $this->labelKey = $labelKey;
  }
  
  public function getLabelKey()
  {
    return $this->labelKey;
  }
  
  public function setLabelValue($labelValue)
  {
    $this->labelValue = $labelValue;
  }
  
  public function getLabelValue()
  {
    return $this->labelValue;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1DimensionLabelDimensionMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1DimensionLabelDimensionMetadata');
