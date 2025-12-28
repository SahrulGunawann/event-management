<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1SynonymSetSynonym extends \Google\Collection
{
  protected $collection_key = 'words';
  
  public $words;

  
  public function setWords($words)
  {
    $this->words = $words;
  }
  
  public function getWords()
  {
    return $this->words;
  }
}


class_alias(GoogleCloudContentwarehouseV1SynonymSetSynonym::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1SynonymSetSynonym');
