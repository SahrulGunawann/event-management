<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageSelectItemInfo extends \Google\Collection
{
  protected $collection_key = 'synonyms';
  
  public $key;
  
  public $synonyms;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(GoogleCloudDialogflowV2IntentMessageSelectItemInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageSelectItemInfo');
