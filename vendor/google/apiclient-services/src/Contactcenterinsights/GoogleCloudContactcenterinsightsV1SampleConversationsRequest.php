<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1SampleConversationsRequest extends \Google\Model
{
  protected $destinationDatasetType = GoogleCloudContactcenterinsightsV1Dataset::class;
  protected $destinationDatasetDataType = '';
  
  public $parent;
  protected $sampleRuleType = GoogleCloudContactcenterinsightsV1SampleRule::class;
  protected $sampleRuleDataType = '';

  
  public function setDestinationDataset(GoogleCloudContactcenterinsightsV1Dataset $destinationDataset)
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
  
  public function setSampleRule(GoogleCloudContactcenterinsightsV1SampleRule $sampleRule)
  {
    $this->sampleRule = $sampleRule;
  }
  
  public function getSampleRule()
  {
    return $this->sampleRule;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1SampleConversationsRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1SampleConversationsRequest');
