<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CompleteQueryResponseAttributeResult extends \Google\Collection
{
  protected $collection_key = 'suggestions';
  
  public $suggestions;

  
  public function setSuggestions($suggestions)
  {
    $this->suggestions = $suggestions;
  }
  
  public function getSuggestions()
  {
    return $this->suggestions;
  }
}


class_alias(GoogleCloudRetailV2CompleteQueryResponseAttributeResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CompleteQueryResponseAttributeResult');
