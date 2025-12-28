<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainSampleConversationsRequest extends \Google\Model
{
  protected $destinationDatasetType = GoogleCloudContactcenterinsightsV1mainDataset::class;
  protected $destinationDatasetDataType = '';
  
  public $parent;
  protected $sampleRuleType = GoogleCloudContactcenterinsightsV1mainSampleRule::class;
  protected $sampleRuleDataType = '';

  
  public function setDestinationDataset(GoogleCloudContactcenterinsightsV1mainDataset $destinationDataset)
  {
    $this->destinationDataset = $destinationDataset;
  }
  
  public function getDestinationDataset()
  {
    return $this->destinationDataset;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setSampleRule(GoogleCloudContactcenterinsightsV1mainSampleRule $sampleRule)
  {
    $this->sampleRule = $sampleRule;
  }
  
  public function getSampleRule()
  {
    return $this->sampleRule;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainSampleConversationsRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainSampleConversationsRequest');
