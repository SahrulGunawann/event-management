<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2IntentClassificationConfigInlineSource extends \Google\Collection
{
  protected $collection_key = 'inlineForceIntents';
  protected $inlineForceIntentsType = GoogleCloudRetailV2IntentClassificationConfigInlineForceIntent::class;
  protected $inlineForceIntentsDataType = 'array';

  
  public function setInlineForceIntents($inlineForceIntents)
  {
    $this->inlineForceIntents = $inlineForceIntents;
  }
  
  public function getInlineForceIntents()
  {
    return $this->inlineForceIntents;
  }
}


class_alias(GoogleCloudRetailV2IntentClassificationConfigInlineSource::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2IntentClassificationConfigInlineSource');
