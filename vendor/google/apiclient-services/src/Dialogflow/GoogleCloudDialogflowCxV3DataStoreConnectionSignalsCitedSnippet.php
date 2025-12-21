<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DataStoreConnectionSignalsCitedSnippet extends \Google\Model
{
  protected $searchSnippetType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSearchSnippet::class;
  protected $searchSnippetDataType = '';
  
  public $snippetIndex;

  
  public function setSearchSnippet(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSearchSnippet $searchSnippet)
  {
    $this->searchSnippet = $searchSnippet;
  }
  
  public function getSearchSnippet()
  {
    return $this->searchSnippet;
  }
  
  public function setSnippetIndex($snippetIndex)
  {
    $this->snippetIndex = $snippetIndex;
  }
  
  public function getSnippetIndex()
  {
    return $this->snippetIndex;
  }
}


class_alias(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsCitedSnippet::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DataStoreConnectionSignalsCitedSnippet');
