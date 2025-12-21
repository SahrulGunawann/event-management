<?php


namespace Google\Service\CloudSearch;

class FuseboxItem extends \Google\Model
{
  protected $attributesType = Attributes::class;
  protected $attributesDataType = '';
  
  public $creationTimeMicroseconds;
  protected $historyType = History::class;
  protected $historyDataType = '';
  protected $itemKeyType = MultiKey::class;
  protected $itemKeyDataType = '';
  protected $labelsType = Labels::class;
  protected $labelsDataType = '';
  
  public $lastModificationTimeUs;
  protected $lockerReferencesType = References::class;
  protected $lockerReferencesDataType = '';
  protected $matchInfoType = MatchInfo::class;
  protected $matchInfoDataType = '';
  protected $partsType = ItemParts::class;
  protected $partsDataType = '';
  
  public $readTs;
  protected $referencesType = References::class;
  protected $referencesDataType = '';
  
  public $snippet;
  protected $threadKeyType = MultiKey::class;
  protected $threadKeyDataType = '';
  
  public $threadLocator;
  protected $triggersType = Triggers::class;
  protected $triggersDataType = '';
  
  public $version;

  
  public function setAttributes(Attributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCreationTimeMicroseconds($creationTimeMicroseconds)
  {
    $this->creationTimeMicroseconds = $creationTimeMicroseconds;
  }
  
  public function getCreationTimeMicroseconds()
  {
    return $this->creationTimeMicroseconds;
  }
  
  public function setHistory(History $history)
  {
    $this->history = $history;
  }
  
  public function getHistory()
  {
    return $this->history;
  }
  
  public function setItemKey(MultiKey $itemKey)
  {
    $this->itemKey = $itemKey;
  }
  
  public function getItemKey()
  {
    return $this->itemKey;
  }
  
  public function setLabels(Labels $labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastModificationTimeUs($lastModificationTimeUs)
  {
    $this->lastModificationTimeUs = $lastModificationTimeUs;
  }
  
  public function getLastModificationTimeUs()
  {
    return $this->lastModificationTimeUs;
  }
  
  public function setLockerReferences(References $lockerReferences)
  {
    $this->lockerReferences = $lockerReferences;
  }
  
  public function getLockerReferences()
  {
    return $this->lockerReferences;
  }
  
  public function setMatchInfo(MatchInfo $matchInfo)
  {
    $this->matchInfo = $matchInfo;
  }
  
  public function getMatchInfo()
  {
    return $this->matchInfo;
  }
  
  public function setParts(ItemParts $parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
  
  public function setReadTs($readTs)
  {
    $this->readTs = $readTs;
  }
  
  public function getReadTs()
  {
    return $this->readTs;
  }
  
  public function setReferences(References $references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setThreadKey(MultiKey $threadKey)
  {
    $this->threadKey = $threadKey;
  }
  
  public function getThreadKey()
  {
    return $this->threadKey;
  }
  
  public function setThreadLocator($threadLocator)
  {
    $this->threadLocator = $threadLocator;
  }
  
  public function getThreadLocator()
  {
    return $this->threadLocator;
  }
  
  public function setTriggers(Triggers $triggers)
  {
    $this->triggers = $triggers;
  }
  
  public function getTriggers()
  {
    return $this->triggers;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(FuseboxItem::class, 'Google_Service_CloudSearch_FuseboxItem');
