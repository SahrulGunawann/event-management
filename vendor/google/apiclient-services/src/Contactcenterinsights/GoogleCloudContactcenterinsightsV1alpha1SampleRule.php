<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SampleRule extends \Google\Model
{
  
  public $conversationFilter;
  
  public $dimension;
  
  public $samplePercentage;
  
  public $sampleRow;

  
  public function setConversationFilter($conversationFilter)
  {
    $this->conversationFilter = $conversationFilter;
  }
  
  public function getConversationFilter()
  {
    return $this->conversationFilter;
  }
  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  public function setSamplePercentage($samplePercentage)
  {
    $this->samplePercentage = $samplePercentage;
  }
  public function getSamplePercentage()
  {
    return $this->samplePercentage;
  }
  
  public function setSampleRow($sampleRow)
  {
    $this->sampleRow = $sampleRow;
  }
  
  public function getSampleRow()
  {
    return $this->sampleRow;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1SampleRule::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SampleRule');
