<?php


namespace Google\Service\FirebaseRules;

class Ruleset extends \Google\Model
{
  
  public $attachmentPoint;
  
  public $createTime;
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  
  public $name;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setAttachmentPoint($attachmentPoint)
  {
    $this->attachmentPoint = $attachmentPoint;
  }
  
  public function getAttachmentPoint()
  {
    return $this->attachmentPoint;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setMetadata(Metadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(Ruleset::class, 'Google_Service_FirebaseRules_Ruleset');
