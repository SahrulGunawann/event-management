<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2IntentClassificationConfig extends \Google\Collection
{
  protected $collection_key = 'example';
  
  public $blocklistKeywords;
  
  public $disabledIntentTypes;
  protected $exampleType = GoogleCloudRetailV2IntentClassificationConfigExample::class;
  protected $exampleDataType = 'array';
  protected $inlineSourceType = GoogleCloudRetailV2IntentClassificationConfigInlineSource::class;
  protected $inlineSourceDataType = '';
  
  public $modelPreamble;

  
  public function setBlocklistKeywords($blocklistKeywords)
  {
    $this->blocklistKeywords = $blocklistKeywords;
  }
  
  public function getBlocklistKeywords()
  {
    return $this->blocklistKeywords;
  }
  
  public function setDisabledIntentTypes($disabledIntentTypes)
  {
    $this->disabledIntentTypes = $disabledIntentTypes;
  }
  
  public function getDisabledIntentTypes()
  {
    return $this->disabledIntentTypes;
  }
  
  public function setExample($example)
  {
    $this->example = $example;
  }
  
  public function getExample()
  {
    return $this->example;
  }
  
  public function setInlineSource(GoogleCloudRetailV2IntentClassificationConfigInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
  
  public function setModelPreamble($modelPreamble)
  {
    $this->modelPreamble = $modelPreamble;
  }
  
  public function getModelPreamble()
  {
    return $this->modelPreamble;
  }
}


class_alias(GoogleCloudRetailV2IntentClassificationConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2IntentClassificationConfig');
