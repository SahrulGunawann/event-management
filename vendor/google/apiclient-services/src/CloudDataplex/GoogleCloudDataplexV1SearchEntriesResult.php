<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SearchEntriesResult extends \Google\Model
{
  protected $dataplexEntryType = GoogleCloudDataplexV1Entry::class;
  protected $dataplexEntryDataType = '';
  
  public $linkedResource;
  protected $snippetsType = GoogleCloudDataplexV1SearchEntriesResultSnippets::class;
  protected $snippetsDataType = '';

  
  public function setDataplexEntry(GoogleCloudDataplexV1Entry $dataplexEntry)
  {
    $this->dataplexEntry = $dataplexEntry;
  }
  
  public function getDataplexEntry()
  {
    return $this->dataplexEntry;
  }
  
  public function setLinkedResource($linkedResource)
  {
    $this->linkedResource = $linkedResource;
  }
  
  public function getLinkedResource()
  {
    return $this->linkedResource;
  }
  
  public function setSnippets(GoogleCloudDataplexV1SearchEntriesResultSnippets $snippets)
  {
    $this->snippets = $snippets;
  }
  
  public function getSnippets()
  {
    return $this->snippets;
  }
}


class_alias(GoogleCloudDataplexV1SearchEntriesResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SearchEntriesResult');
