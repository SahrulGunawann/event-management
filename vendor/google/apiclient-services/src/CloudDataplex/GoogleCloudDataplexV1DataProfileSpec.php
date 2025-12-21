<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileSpec extends \Google\Model
{
  
  public $catalogPublishingEnabled;
  protected $excludeFieldsType = GoogleCloudDataplexV1DataProfileSpecSelectedFields::class;
  protected $excludeFieldsDataType = '';
  protected $includeFieldsType = GoogleCloudDataplexV1DataProfileSpecSelectedFields::class;
  protected $includeFieldsDataType = '';
  protected $postScanActionsType = GoogleCloudDataplexV1DataProfileSpecPostScanActions::class;
  protected $postScanActionsDataType = '';
  
  public $rowFilter;
  
  public $samplingPercent;

  
  public function setCatalogPublishingEnabled($catalogPublishingEnabled)
  {
    $this->catalogPublishingEnabled = $catalogPublishingEnabled;
  }
  
  public function getCatalogPublishingEnabled()
  {
    return $this->catalogPublishingEnabled;
  }
  
  public function setExcludeFields(GoogleCloudDataplexV1DataProfileSpecSelectedFields $excludeFields)
  {
    $this->excludeFields = $excludeFields;
  }
  
  public function getExcludeFields()
  {
    return $this->excludeFields;
  }
  
  public function setIncludeFields(GoogleCloudDataplexV1DataProfileSpecSelectedFields $includeFields)
  {
    $this->includeFields = $includeFields;
  }
  
  public function getIncludeFields()
  {
    return $this->includeFields;
  }
  
  public function setPostScanActions(GoogleCloudDataplexV1DataProfileSpecPostScanActions $postScanActions)
  {
    $this->postScanActions = $postScanActions;
  }
  
  public function getPostScanActions()
  {
    return $this->postScanActions;
  }
  
  public function setRowFilter($rowFilter)
  {
    $this->rowFilter = $rowFilter;
  }
  
  public function getRowFilter()
  {
    return $this->rowFilter;
  }
  
  public function setSamplingPercent($samplingPercent)
  {
    $this->samplingPercent = $samplingPercent;
  }
  
  public function getSamplingPercent()
  {
    return $this->samplingPercent;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileSpec');
