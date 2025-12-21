<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RuleTwowaySynonymsAction extends \Google\Collection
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


class_alias(GoogleCloudRetailV2RuleTwowaySynonymsAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RuleTwowaySynonymsAction');
