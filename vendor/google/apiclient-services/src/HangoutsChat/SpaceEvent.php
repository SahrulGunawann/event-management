<?php


namespace Google\Service\HangoutsChat;

class SpaceEvent extends \Google\Model
{
  
  public $eventTime;
  
  public $eventType;
  protected $membershipBatchCreatedEventDataType = MembershipBatchCreatedEventData::class;
  protected $membershipBatchCreatedEventDataDataType = '';
  protected $membershipBatchDeletedEventDataType = MembershipBatchDeletedEventData::class;
  protected $membershipBatchDeletedEventDataDataType = '';
  protected $membershipBatchUpdatedEventDataType = MembershipBatchUpdatedEventData::class;
  protected $membershipBatchUpdatedEventDataDataType = '';
  protected $membershipCreatedEventDataType = MembershipCreatedEventData::class;
  protected $membershipCreatedEventDataDataType = '';
  protected $membershipDeletedEventDataType = MembershipDeletedEventData::class;
  protected $membershipDeletedEventDataDataType = '';
  protected $membershipUpdatedEventDataType = MembershipUpdatedEventData::class;
  protected $membershipUpdatedEventDataDataType = '';
  protected $messageBatchCreatedEventDataType = MessageBatchCreatedEventData::class;
  protected $messageBatchCreatedEventDataDataType = '';
  protected $messageBatchDeletedEventDataType = MessageBatchDeletedEventData::class;
  protected $messageBatchDeletedEventDataDataType = '';
  protected $messageBatchUpdatedEventDataType = MessageBatchUpdatedEventData::class;
  protected $messageBatchUpdatedEventDataDataType = '';
  protected $messageCreatedEventDataType = MessageCreatedEventData::class;
  protected $messageCreatedEventDataDataType = '';
  protected $messageDeletedEventDataType = MessageDeletedEventData::class;
  protected $messageDeletedEventDataDataType = '';
  protected $messageUpdatedEventDataType = MessageUpdatedEventData::class;
  protected $messageUpdatedEventDataDataType = '';
  
  public $name;
  protected $reactionBatchCreatedEventDataType = ReactionBatchCreatedEventData::class;
  protected $reactionBatchCreatedEventDataDataType = '';
  protected $reactionBatchDeletedEventDataType = ReactionBatchDeletedEventData::class;
  protected $reactionBatchDeletedEventDataDataType = '';
  protected $reactionCreatedEventDataType = ReactionCreatedEventData::class;
  protected $reactionCreatedEventDataDataType = '';
  protected $reactionDeletedEventDataType = ReactionDeletedEventData::class;
  protected $reactionDeletedEventDataDataType = '';
  protected $spaceBatchUpdatedEventDataType = SpaceBatchUpdatedEventData::class;
  protected $spaceBatchUpdatedEventDataDataType = '';
  protected $spaceUpdatedEventDataType = SpaceUpdatedEventData::class;
  protected $spaceUpdatedEventDataDataType = '';

  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setMembershipBatchCreatedEventData(MembershipBatchCreatedEventData $membershipBatchCreatedEventData)
  {
    $this->membershipBatchCreatedEventData = $membershipBatchCreatedEventData;
  }
  
  public function getMembershipBatchCreatedEventData()
  {
    return $this->membershipBatchCreatedEventData;
  }
  
  public function setMembershipBatchDeletedEventData(MembershipBatchDeletedEventData $membershipBatchDeletedEventData)
  {
    $this->membershipBatchDeletedEventData = $membershipBatchDeletedEventData;
  }
  
  public function getMembershipBatchDeletedEventData()
  {
    return $this->membershipBatchDeletedEventData;
  }
  
  public function setMembershipBatchUpdatedEventData(MembershipBatchUpdatedEventData $membershipBatchUpdatedEventData)
  {
    $this->membershipBatchUpdatedEventData = $membershipBatchUpdatedEventData;
  }
  
  public function getMembershipBatchUpdatedEventData()
  {
    return $this->membershipBatchUpdatedEventData;
  }
  
  public function setMembershipCreatedEventData(MembershipCreatedEventData $membershipCreatedEventData)
  {
    $this->membershipCreatedEventData = $membershipCreatedEventData;
  }
  
  public function getMembershipCreatedEventData()
  {
    return $this->membershipCreatedEventData;
  }
  
  public function setMembershipDeletedEventData(MembershipDeletedEventData $membershipDeletedEventData)
  {
    $this->membershipDeletedEventData = $membershipDeletedEventData;
  }
  
  public function getMembershipDeletedEventData()
  {
    return $this->membershipDeletedEventData;
  }
  
  public function setMembershipUpdatedEventData(MembershipUpdatedEventData $membershipUpdatedEventData)
  {
    $this->membershipUpdatedEventData = $membershipUpdatedEventData;
  }
  
  public function getMembershipUpdatedEventData()
  {
    return $this->membershipUpdatedEventData;
  }
  
  public function setMessageBatchCreatedEventData(MessageBatchCreatedEventData $messageBatchCreatedEventData)
  {
    $this->messageBatchCreatedEventData = $messageBatchCreatedEventData;
  }
  
  public function getMessageBatchCreatedEventData()
  {
    return $this->messageBatchCreatedEventData;
  }
  
  public function setMessageBatchDeletedEventData(MessageBatchDeletedEventData $messageBatchDeletedEventData)
  {
    $this->messageBatchDeletedEventData = $messageBatchDeletedEventData;
  }
  
  public function getMessageBatchDeletedEventData()
  {
    return $this->messageBatchDeletedEventData;
  }
  
  public function setMessageBatchUpdatedEventData(MessageBatchUpdatedEventData $messageBatchUpdatedEventData)
  {
    $this->messageBatchUpdatedEventData = $messageBatchUpdatedEventData;
  }
  
  public function getMessageBatchUpdatedEventData()
  {
    return $this->messageBatchUpdatedEventData;
  }
  
  public function setMessageCreatedEventData(MessageCreatedEventData $messageCreatedEventData)
  {
    $this->messageCreatedEventData = $messageCreatedEventData;
  }
  
  public function getMessageCreatedEventData()
  {
    return $this->messageCreatedEventData;
  }
  
  public function setMessageDeletedEventData(MessageDeletedEventData $messageDeletedEventData)
  {
    $this->messageDeletedEventData = $messageDeletedEventData;
  }
  
  public function getMessageDeletedEventData()
  {
    return $this->messageDeletedEventData;
  }
  
  public function setMessageUpdatedEventData(MessageUpdatedEventData $messageUpdatedEventData)
  {
    $this->messageUpdatedEventData = $messageUpdatedEventData;
  }
  
  public function getMessageUpdatedEventData()
  {
    return $this->messageUpdatedEventData;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReactionBatchCreatedEventData(ReactionBatchCreatedEventData $reactionBatchCreatedEventData)
  {
    $this->reactionBatchCreatedEventData = $reactionBatchCreatedEventData;
  }
  
  public function getReactionBatchCreatedEventData()
  {
    return $this->reactionBatchCreatedEventData;
  }
  
  public function setReactionBatchDeletedEventData(ReactionBatchDeletedEventData $reactionBatchDeletedEventData)
  {
    $this->reactionBatchDeletedEventData = $reactionBatchDeletedEventData;
  }
  
  public function getReactionBatchDeletedEventData()
  {
    return $this->reactionBatchDeletedEventData;
  }
  
  public function setReactionCreatedEventData(ReactionCreatedEventData $reactionCreatedEventData)
  {
    $this->reactionCreatedEventData = $reactionCreatedEventData;
  }
  
  public function getReactionCreatedEventData()
  {
    return $this->reactionCreatedEventData;
  }
  
  public function setReactionDeletedEventData(ReactionDeletedEventData $reactionDeletedEventData)
  {
    $this->reactionDeletedEventData = $reactionDeletedEventData;
  }
  
  public function getReactionDeletedEventData()
  {
    return $this->reactionDeletedEventData;
  }
  
  public function setSpaceBatchUpdatedEventData(SpaceBatchUpdatedEventData $spaceBatchUpdatedEventData)
  {
    $this->spaceBatchUpdatedEventData = $spaceBatchUpdatedEventData;
  }
  
  public function getSpaceBatchUpdatedEventData()
  {
    return $this->spaceBatchUpdatedEventData;
  }
  
  public function setSpaceUpdatedEventData(SpaceUpdatedEventData $spaceUpdatedEventData)
  {
    $this->spaceUpdatedEventData = $spaceUpdatedEventData;
  }
  
  public function getSpaceUpdatedEventData()
  {
    return $this->spaceUpdatedEventData;
  }
}


class_alias(SpaceEvent::class, 'Google_Service_HangoutsChat_SpaceEvent');
