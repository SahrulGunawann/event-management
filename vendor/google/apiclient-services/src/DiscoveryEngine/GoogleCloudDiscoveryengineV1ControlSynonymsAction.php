<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ControlSynonymsAction extends \Google\Collection
{
  protected $collection_key = 'synonyms';
  
  public $synonyms;

  
  public function setSynonyms($synonyms)
  {
    $this->synonyms = $synonyms;
  }
  
  public function getSynonyms()
  {
    return $this->synonyms;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ControlSynonymsAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ControlSynonymsAction');
