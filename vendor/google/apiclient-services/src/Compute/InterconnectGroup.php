<?php


namespace Google\Service\Compute;

class InterconnectGroup extends \Google\Model
{
  protected $configuredType = InterconnectGroupConfigured::class;
  protected $configuredDataType = '';
  
  public $creationTimestamp;
  
  public $description;
  
  public $etag;
  
  public $id;
  protected $intentType = InterconnectGroupIntent::class;
  protected $intentDataType = '';
  protected $interconnectsType = InterconnectGroupInterconnect::class;
  protected $interconnectsDataType = 'map';
  
  public $kind;
  
  public $name;
  protected $physicalStructureType = InterconnectGroupPhysicalStructure::class;
  protected $physicalStructureDataType = '';
  
  public $selfLink;

  
  public function setConfigured(InterconnectGroupConfigured $configured)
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
  
  public function setIntent(InterconnectGroupIntent $intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setInterconnects($interconnects)
  {
    $this->interconnects = $interconnects;
  }
  
  public function getInterconnects()
  {
    return $this->interconnects;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhysicalStructure(InterconnectGroupPhysicalStructure $physicalStructure)
  {
    $this->physicalStructure = $physicalStructure;
  }
  
  public function getPhysicalStructure()
  {
    return $this->physicalStructure;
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


class_alias(InterconnectGroup::class, 'Google_Service_Compute_InterconnectGroup');
