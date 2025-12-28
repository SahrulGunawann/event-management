<?php


namespace Google\Service\Networkconnectivity;

class PolicyBasedRoute extends \Google\Collection
{
  
  public const NEXT_HOP_OTHER_ROUTES_OTHER_ROUTES_UNSPECIFIED = 'OTHER_ROUTES_UNSPECIFIED';
  
  public const NEXT_HOP_OTHER_ROUTES_DEFAULT_ROUTING = 'DEFAULT_ROUTING';
  protected $collection_key = 'warnings';
  
  public $createTime;
  
  public $description;
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  protected $interconnectAttachmentType = InterconnectAttachment::class;
  protected $interconnectAttachmentDataType = '';
  
  public $kind;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $nextHopIlbIp;
  
  public $nextHopOtherRoutes;
  
  public $priority;
  
  public $selfLink;
  
  public $updateTime;
  protected $virtualMachineType = VirtualMachine::class;
  protected $virtualMachineDataType = '';
  protected $warningsType = Warnings::class;
  protected $warningsDataType = 'array';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setInterconnectAttachment(InterconnectAttachment $interconnectAttachment)
  {
    $this->interconnectAttachment = $interconnectAttachment;
  }
  
  public function getInterconnectAttachment()
  {
    return $this->interconnectAttachment;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNextHopIlbIp($nextHopIlbIp)
  {
    $this->nextHopIlbIp = $nextHopIlbIp;
  }
  
  public function getNextHopIlbIp()
  {
    return $this->nextHopIlbIp;
  }
  
  public function setNextHopOtherRoutes($nextHopOtherRoutes)
  {
    $this->nextHopOtherRoutes = $nextHopOtherRoutes;
  }
  
  public function getNextHopOtherRoutes()
  {
    return $this->nextHopOtherRoutes;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVirtualMachine(VirtualMachine $virtualMachine)
  {
    $this->virtualMachine = $virtualMachine;
  }
  
  public function getVirtualMachine()
  {
    return $this->virtualMachine;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(PolicyBasedRoute::class, 'Google_Service_Networkconnectivity_PolicyBasedRoute');
