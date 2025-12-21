<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaControlSynonymsAction extends \Google\Collection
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


class_alias(GoogleCloudDiscoveryengineV1alphaControlSynonymsAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaControlSynonymsAction');
