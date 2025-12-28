<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroup extends \Google\Model
{
  protected $attachmentsType = InterconnectAttachmentGroupAttachment::class;
  protected $attachmentsDataType = 'map';
  protected $configuredType = InterconnectAttachmentGroupConfigured::class;
  protected $configuredDataType = '';
  
  public $creationTimestamp;
  
  public $description;
  
  public $etag;
  
  public $id;
  protected $intentType = InterconnectAttachmentGroupIntent::class;
  protected $intentDataType = '';
  
  public $interconnectGroup;
  
  public $kind;
  protected $logicalStructureType = InterconnectAttachmentGroupLogicalStructure::class;
  protected $logicalStructureDataType = '';
  
  public $name;
  
  public $selfLink;

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
  public function setConfigured(InterconnectAttachmentGroupConfigured $configured)
  {
    $this->configured = $configured;
  }
  
  public function getConfigured()
  {
    return $this->configured;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIntent(InterconnectAttachmentGroupIntent $intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setInterconnectGroup($interconnectGroup)
  {
    $this->interconnectGroup = $interconnectGroup;
  }
  
  public function getInterconnectGroup()
  {
    return $this->interconnectGroup;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLogicalStructure(InterconnectAttachmentGroupLogicalStructure $logicalStructure)
  {
    $this->logicalStructure = $logicalStructure;
  }
  
  public function getLogicalStructure()
  {
    return $this->logicalStructure;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(InterconnectAttachmentGroup::class, 'Google_Service_Compute_InterconnectAttachmentGroup');
