<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ImportItem extends \Google\Collection
{
  protected $collection_key = 'aspectKeys';
  
  public $aspectKeys;
  protected $entryType = GoogleCloudDataplexV1Entry::class;
  protected $entryDataType = '';
  protected $entryLinkType = GoogleCloudDataplexV1EntryLink::class;
  protected $entryLinkDataType = '';
  
  public $updateMask;

  
  public function setAspectKeys($aspectKeys)
  {
    $this->aspectKeys = $aspectKeys;
  }
  
  public function getAspectKeys()
  {
    return $this->aspectKeys;
  }
  
  public function setEntry(GoogleCloudDataplexV1Entry $entry)
  {
    $this->entry = $entry;
  }
  
  public function getEntry()
  {
    return $this->entry;
  }
  
  public function setEntryLink(GoogleCloudDataplexV1EntryLink $entryLink)
  {
    $this->entryLink = $entryLink;
  }
  
  public function getEntryLink()
  {
    return $this->entryLink;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudDataplexV1ImportItem::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ImportItem');
