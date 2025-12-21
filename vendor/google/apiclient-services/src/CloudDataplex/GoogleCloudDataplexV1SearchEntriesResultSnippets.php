<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SearchEntriesResultSnippets extends \Google\Model
{
  protected $dataplexEntryType = GoogleCloudDataplexV1Entry::class;
  protected $dataplexEntryDataType = '';

  
  public function setDataplexEntry(GoogleCloudDataplexV1Entry $dataplexEntry)
  {
    $this->dataplexEntry = $dataplexEntry;
  }
  
  public function getDataplexEntry()
  {
    return $this->dataplexEntry;
  }
}


class_alias(GoogleCloudDataplexV1SearchEntriesResultSnippets::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SearchEntriesResultSnippets');
