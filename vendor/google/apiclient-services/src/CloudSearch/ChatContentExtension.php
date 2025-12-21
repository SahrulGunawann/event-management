<?php


namespace Google\Service\CloudSearch;

class ChatContentExtension extends \Google\Collection
{
  protected $collection_key = 'annotation';
  protected $annotationType = EventAnnotation::class;
  protected $annotationDataType = 'array';
  protected $dynamitePlaceholderMetadataType = ChatConserverDynamitePlaceholderMetadata::class;
  protected $dynamitePlaceholderMetadataDataType = '';
  
  public $eventOtrStatus;
  protected $groupLinkSharingModificationEventType = GroupLinkSharingModificationEvent::class;
  protected $groupLinkSharingModificationEventDataType = '';
  protected $hangoutEventType = HangoutEvent::class;
  protected $hangoutEventDataType = '';
  protected $inviteAcceptedEventType = InviteAcceptedEvent::class;
  protected $inviteAcceptedEventDataType = '';
  protected $membershipChangeEventType = MembershipChangeEvent::class;
  protected $membershipChangeEventDataType = '';
  protected $otrChatMessageEventType = OtrChatMessageEvent::class;
  protected $otrChatMessageEventDataType = '';
  protected $otrModificationEventType = OtrModificationEvent::class;
  protected $otrModificationEventDataType = '';
  protected $renameEventType = RenameEvent::class;
  protected $renameEventDataType = '';

  
  public function setAnnotation($annotation)
  {
    $this->annotation = $annotation;
  }
  
  public function getAnnotation()
  {
    return $this->annotation;
  }
  
  public function setDynamitePlaceholderMetadata(ChatConserverDynamitePlaceholderMetadata $dynamitePlaceholderMetadata)
  {
    $this->dynamitePlaceholderMetadata = $dynamitePlaceholderMetadata;
  }
  
  public function getDynamitePlaceholderMetadata()
  {
    return $this->dynamitePlaceholderMetadata;
  }
  
  public function setEventOtrStatus($eventOtrStatus)
  {
    $this->eventOtrStatus = $eventOtrStatus;
  }
  
  public function getEventOtrStatus()
  {
    return $this->eventOtrStatus;
  }
  
  public function setGroupLinkSharingModificationEvent(GroupLinkSharingModificationEvent $groupLinkSharingModificationEvent)
  {
    $this->groupLinkSharingModificationEvent = $groupLinkSharingModificationEvent;
  }
  
  public function getGroupLinkSharingModificationEvent()
  {
    return $this->groupLinkSharingModificationEvent;
  }
  
  public function setHangoutEvent(HangoutEvent $hangoutEvent)
  {
    $this->hangoutEvent = $hangoutEvent;
  }
  
  public function getHangoutEvent()
  {
    return $this->hangoutEvent;
  }
  
  public function setInviteAcceptedEvent(InviteAcceptedEvent $inviteAcceptedEvent)
  {
    $this->inviteAcceptedEvent = $inviteAcceptedEvent;
  }
  
  public function getInviteAcceptedEvent()
  {
    return $this->inviteAcceptedEvent;
  }
  
  public function setMembershipChangeEvent(MembershipChangeEvent $membershipChangeEvent)
  {
    $this->membershipChangeEvent = $membershipChangeEvent;
  }
  
  public function getMembershipChangeEvent()
  {
    return $this->membershipChangeEvent;
  }
  
  public function setOtrChatMessageEvent(OtrChatMessageEvent $otrChatMessageEvent)
  {
    $this->otrChatMessageEvent = $otrChatMessageEvent;
  }
  
  public function getOtrChatMessageEvent()
  {
    return $this->otrChatMessageEvent;
  }
  
  public function setOtrModificationEvent(OtrModificationEvent $otrModificationEvent)
  {
    $this->otrModificationEvent = $otrModificationEvent;
  }
  
  public function getOtrModificationEvent()
  {
    return $this->otrModificationEvent;
  }
  
  public function setRenameEvent(RenameEvent $renameEvent)
  {
    $this->renameEvent = $renameEvent;
  }
  
  public function getRenameEvent()
  {
    return $this->renameEvent;
  }
}


class_alias(ChatContentExtension::class, 'Google_Service_CloudSearch_ChatContentExtension');
