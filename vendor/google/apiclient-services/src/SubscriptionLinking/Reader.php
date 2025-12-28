<?php


namespace Google\Service\SubscriptionLinking;

class Reader extends \Google\Model
{
  
  public $createTime;
  
  public $name;
  
  public $originatingPublicationId;
  
  public $ppid;
  
  public $publicationId;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOriginatingPublicationId($originatingPublicationId)
  {
    $this->originatingPublicationId = $originatingPublicationId;
  }
  
  public function getOriginatingPublicationId()
  {
    return $this->originatingPublicationId;
  }
  
  public function setPpid($ppid)
  {
    $this->ppid = $ppid;
  }
  
  public function getPpid()
  {
    return $this->ppid;
  }
  
  public function setPublicationId($publicationId)
  {
    $this->publicationId = $publicationId;
  }
  
  public function getPublicationId()
  {
    return $this->publicationId;
  }
}


class_alias(Reader::class, 'Google_Service_SubscriptionLinking_Reader');
