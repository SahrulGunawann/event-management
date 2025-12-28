<?php


namespace Google\Service\Eventarc;

class Enrollment extends \Google\Model
{
  
  public $annotations;
  
  public $celMatch;
  
  public $createTime;
  
  public $destination;
  
  public $displayName;
  
  public $etag;
  
  public $labels;
  
  public $messageBus;
  
  public $name;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCelMatch($celMatch)
  {
    $this->celMatch = $celMatch;
  }
  
  public function getCelMatch()
  {
    return $this->celMatch;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMessageBus($messageBus)
  {
    $this->messageBus = $messageBus;
  }
  
  public function getMessageBus()
  {
    return $this->messageBus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Enrollment::class, 'Google_Service_Eventarc_Enrollment');
