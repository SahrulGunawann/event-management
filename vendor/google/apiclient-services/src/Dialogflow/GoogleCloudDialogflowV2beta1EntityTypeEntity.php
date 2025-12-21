<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1EntityTypeEntity extends \Google\Collection
{
  protected $collection_key = 'synonyms';
  
  public $synonyms;
  
  public $value;

  
  public function setSynonyms($synonyms)
  {
    $this->synonyms = $synonyms;
  }
  
  public function getSynonyms()
  {
    return $this->synonyms;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudDialogflowV2beta1EntityTypeEntity::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1EntityTypeEntity');
