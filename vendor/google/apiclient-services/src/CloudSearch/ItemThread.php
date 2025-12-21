<?php


namespace Google\Service\CloudSearch;

class ItemThread extends \Google\Collection
{
  protected $collection_key = 'item';
  protected $clusterInfoType = ClusterInfo::class;
  protected $clusterInfoDataType = '';
  protected $itemType = FuseboxItem::class;
  protected $itemDataType = 'array';
  
  public $lastItemId;
  protected $matchInfoType = FuseboxItemThreadMatchInfo::class;
  protected $matchInfoDataType = '';
  
  public $snippet;
  protected $threadKeyType = MultiKey::class;
  protected $threadKeyDataType = '';
  
  public $threadLocator;
  protected $topicStateType = TopicState::class;
  protected $topicStateDataType = '';
  
  public $version;

  
  public function setClusterInfo(ClusterInfo $clusterInfo)
  {
    $this->clusterInfo = $clusterInfo;
  }
  
  public function getClusterInfo()
  {
    return $this->clusterInfo;
  }
  
  public function setItem($item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
  
  public function setLastItemId($lastItemId)
  {
    $this->lastItemId = $lastItemId;
  }
  
  public function getLastItemId()
  {
    return $this->lastItemId;
  }
  
  public function setMatchInfo(FuseboxItemThreadMatchInfo $matchInfo)
  {
    $this->matchInfo = $matchInfo;
  }
  
  public function getMatchInfo()
  {
    return $this->matchInfo;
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
  
  public function setTopicState(TopicState $topicState)
  {
    $this->topicState = $topicState;
  }
  
  public function getTopicState()
  {
    return $this->topicState;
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


class_alias(ItemThread::class, 'Google_Service_CloudSearch_ItemThread');
