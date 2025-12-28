<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1SynonymSet extends \Google\Collection
{
  protected $collection_key = 'synonyms';
  
  public $context;
  
  public $name;
  protected $synonymsType = GoogleCloudContentwarehouseV1SynonymSetSynonym::class;
  protected $synonymsDataType = 'array';

  
  public function setContext($context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSynonyms($synonyms)
  {
    $this->synonyms = $synonyms;
  }
  
  public function getSynonyms()
  {
    return $this->synonyms;
  }
}


class_alias(GoogleCloudContentwarehouseV1SynonymSet::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1SynonymSet');
