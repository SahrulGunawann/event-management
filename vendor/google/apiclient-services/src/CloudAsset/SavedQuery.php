<?php


namespace Google\Service\CloudAsset;

class SavedQuery extends \Google\Model
{
  protected $contentType = QueryContent::class;
  protected $contentDataType = '';
  
  public $createTime;
  
  public $creator;
  
  public $description;
  
  public $labels;
  
  public $lastUpdateTime;
  
  public $lastUpdater;
  
  public $name;

  
  public function setContent(QueryContent $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setLastUpdater($lastUpdater)
  {
    $this->lastUpdater = $lastUpdater;
  }
  
  public function getLastUpdater()
  {
    return $this->lastUpdater;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(SavedQuery::class, 'Google_Service_CloudAsset_SavedQuery');
