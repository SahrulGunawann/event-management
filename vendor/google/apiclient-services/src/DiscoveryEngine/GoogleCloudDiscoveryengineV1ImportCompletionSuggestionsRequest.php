<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequest extends \Google\Model
{
  protected $bigquerySourceType = GoogleCloudDiscoveryengineV1BigQuerySource::class;
  protected $bigquerySourceDataType = '';
  protected $errorConfigType = GoogleCloudDiscoveryengineV1ImportErrorConfig::class;
  protected $errorConfigDataType = '';
  protected $gcsSourceType = GoogleCloudDiscoveryengineV1GcsSource::class;
  protected $gcsSourceDataType = '';
  protected $inlineSourceType = GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequestInlineSource::class;
  protected $inlineSourceDataType = '';

  
  public function setBigquerySource(GoogleCloudDiscoveryengineV1BigQuerySource $bigquerySource)
  {
    $this->bigquerySource = $bigquerySource;
  }
  
  public function getBigquerySource()
  {
    return $this->bigquerySource;
  }
  
  public function setErrorConfig(GoogleCloudDiscoveryengineV1ImportErrorConfig $errorConfig)
  {
    $this->errorConfig = $errorConfig;
  }
  
  public function getErrorConfig()
  {
    return $this->errorConfig;
  }
  
  public function setGcsSource(GoogleCloudDiscoveryengineV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setInlineSource(GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequestInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequest');
